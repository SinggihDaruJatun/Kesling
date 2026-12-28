<?php

use App\Models\Instrument;
use App\Models\Measurement;
use App\Models\Room;
use App\Models\User;
use App\Models\Ward;
use App\Models\WardStandard;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function airflowFixture(): array
{
    $user = User::factory()->create(['role' => 'petugas']);
    $ward = Ward::create(['code' => 'W1', 'name' => 'Ward']);
    $room = Room::create(['ward_id' => $ward->id, 'room_code' => 'R1', 'name' => 'Room', 'length' => 5, 'width' => 4, 'height' => 3]);
    $standard = WardStandard::create(['ward_id' => $ward->id, 'created_by' => $user->id, 'effective_from' => now()->subYear()]);
    $instrument = Instrument::create(['name' => 'Meter', 'type' => 'anemometer', 'serial_number' => 'A1', 'calibration_date' => now()->subYear(), 'calibration_due' => now()->addYear()]);

    return [$user, $room, $standard, ['ward_id' => $ward->id, 'room_id' => $room->id, 'measured_at' => now()->subMinute()->toDateTimeString(), 'instrument_ids' => [$instrument->id]]];
}

it('calculates and stores dimensional airflow points server side', function () {
    [$user, $room, $standard, $data] = airflowFixture();
    $data['airflow_unit'] = 'points';
    $data['airflow_points'] = [
        ['device_type' => 'ac', 'length_m' => 0.5, 'width_m' => 0.4, 'velocity_ms' => 1, 'area_m2' => 999],
        ['device_type' => 'exhaust', 'length_m' => 0.2, 'width_m' => 0.3, 'velocity_ms' => 2],
        ['device_type' => 'fan', 'radius_m' => 0.1, 'velocity_ms' => '1.25'],
    ];

    $this->actingAs($user)->post(route('measurements.store'), $data)->assertSessionHasNoErrors()->assertRedirect();

    $measurement = Measurement::firstOrFail();
    expect((float) $measurement->airflow_m3h)->toEqualWithDelta(1293.37, 0.01);
    expect((float) $measurement->ach_value)->toEqualWithDelta(21.56, 0.01);
    $this->assertDatabaseHas('measurement_points', ['measurement_id' => $measurement->id, 'device_type' => 'ac', 'length_m' => 0.5, 'width_m' => 0.4, 'area_m2' => 0.2]);
    $this->assertDatabaseHas('measurement_points', ['measurement_id' => $measurement->id, 'device_type' => 'exhaust', 'length_m' => 0.2, 'width_m' => 0.3, 'area_m2' => 0.06, 'radius_m' => null]);
    $fan = $measurement->points()->where('device_type', 'fan')->firstOrFail();
    expect((float) $fan->radius_m)->toBe(0.1);
    expect((float) $fan->value)->toBe(1.25);
    expect((float) $fan->area_m2)->toEqualWithDelta(0.0314, 0.0001);
});

it('rejects direct airflow and invalid point dimensions', function (array $airflow, string $error) {
    [$user, $room, $standard, $data] = airflowFixture();

    $this->actingAs($user)->post(route('measurements.store'), $data + $airflow)->assertSessionHasErrors($error);
    $this->assertDatabaseCount('measurements', 0);
})->with([
    'direct unit' => [['airflow_unit' => 'cfm', 'airflow_input' => 500], 'airflow_unit'],
    'legacy on create' => [['airflow_unit' => 'legacy'], 'airflow_unit'],
    'missing points' => [['airflow_unit' => 'points'], 'airflow_points'],
    'unknown type' => [['airflow_unit' => 'points', 'airflow_points' => [['device_type' => 'other', 'velocity_ms' => 1]]], 'airflow_points.0.device_type'],
    'missing width' => [['airflow_unit' => 'points', 'airflow_points' => [['device_type' => 'ac', 'length_m' => 1, 'velocity_ms' => 1]]], 'airflow_points.0.width_m'],
    'exhaust requires width' => [['airflow_unit' => 'points', 'airflow_points' => [['device_type' => 'exhaust', 'length_m' => 1, 'radius_m' => 0.1, 'velocity_ms' => 1]]], 'airflow_points.0.width_m'],
    'zero radius' => [['airflow_unit' => 'points', 'airflow_points' => [['device_type' => 'fan', 'radius_m' => 0, 'velocity_ms' => 1]]], 'airflow_points.0.radius_m'],
    'velocity has three decimals' => [['airflow_unit' => 'points', 'airflow_points' => [['device_type' => 'fan', 'radius_m' => 0.1, 'velocity_ms' => '1.234']]], 'airflow_points.0.velocity_ms'],
]);

it('stores individual readings and calculates airflow using their unrounded average on create and update', function () {
    [$user, $room, $standard, $data] = airflowFixture();
    $data['airflow_unit'] = 'points';
    $data['airflow_points'] = [['device_type' => 'ac', 'length_m' => 1, 'width_m' => 1, 'velocities' => ['1.00', '1.01', '1.01']]];

    $this->actingAs($user)->post(route('measurements.store'), $data)->assertSessionHasNoErrors();

    $measurement = Measurement::firstOrFail();
    $point = $measurement->points()->where('parameter', 'airflow')->firstOrFail();
    expect($point->velocities)->toBe(['1.00', '1.01', '1.01']);
    expect((float) $point->value)->toBe(1.01);
    expect((float) $measurement->airflow_m3h)->toBe(3624.0);
    expect((float) $measurement->ach_value)->toBe(60.4);

    $point->update(['label' => 'Existing label']);
    $data['airflow_points'][0]['id'] = $point->id;
    $data['airflow_points'][0]['velocities'] = ['2.00', '4.00'];
    $this->actingAs($user)->put(route('measurements.update', $measurement), $data)->assertSessionHasNoErrors();
    $point = $measurement->fresh()->points()->where('parameter', 'airflow')->firstOrFail();
    expect($point->velocities)->toBe(['2.00', '4.00']);
    expect($point->label)->toBe('Existing label');
    $this->actingAs($user)->get(route('measurements.edit', $measurement))->assertOk()->assertSee('2.00')->assertSee('4.00');
    expect((float) $point->value)->toBe(3.0);
    expect((float) $measurement->fresh()->ach_value)->toBe(180.0);
});

it('rejects an airflow point belonging to another measurement', function () {
    [$user, $room, $standard, $data] = airflowFixture();
    $other = Measurement::create(['room_id' => $room->id, 'ward_standard_id' => $standard->id, 'user_id' => $user->id, 'measured_at' => now()->subMinute(), 'room_volume_m3' => 60, 'compliance_status' => 'INCOMPLETE']);
    $point = $other->points()->create(['parameter' => 'airflow', 'value' => 1, 'label' => 'Other']);
    $measurement = Measurement::create(['room_id' => $room->id, 'ward_standard_id' => $standard->id, 'user_id' => $user->id, 'measured_at' => now()->subMinute(), 'room_volume_m3' => 60, 'compliance_status' => 'INCOMPLETE']);
    $data['airflow_unit'] = 'points';
    $data['airflow_points'] = [['id' => $point->id, 'device_type' => 'fan', 'radius_m' => 0.1, 'velocities' => [1]]];

    $this->actingAs($user)->put(route('measurements.update', $measurement), $data)->assertSessionHasErrors('airflow_points.0.id');
    expect($point->fresh()->label)->toBe('Other');
});

it('rejects invalid velocity readings', function ($velocities, string $error) {
    [$user, $room, $standard, $data] = airflowFixture();
    $data['airflow_unit'] = 'points';
    $data['airflow_points'] = [['device_type' => 'fan', 'radius_m' => 0.1, 'velocities' => $velocities]];

    $this->actingAs($user)->post(route('measurements.store'), $data)->assertSessionHasErrors($error);
    $this->assertDatabaseCount('measurements', 0);
})->with([
    'empty' => [[], 'airflow_points.0.velocities'],
    'too many' => [[1, 2, 3, 4, 5, 6], 'airflow_points.0.velocities'],
    'blank' => [[1, ''], 'airflow_points.0.velocities.1'],
    'negative' => [[-1], 'airflow_points.0.velocities.0'],
    'too large' => [[31], 'airflow_points.0.velocities.0'],
    'precision' => [['1.234'], 'airflow_points.0.velocities.0'],
]);

it('allows airflow not measured', function () {
    [$user, $room, $standard, $data] = airflowFixture();

    $this->actingAs($user)->post(route('measurements.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
    $this->assertDatabaseHas('measurements', ['room_id' => $room->id, 'airflow_unit' => null, 'airflow_m3h' => null]);
});

it('hides instrument selection and preserves existing instruments on update', function () {
    [$user, $room, $standard, $data] = airflowFixture();
    $measurement = Measurement::create(['room_id' => $room->id, 'ward_standard_id' => $standard->id, 'user_id' => $user->id, 'measured_at' => now()->subMinute(), 'room_volume_m3' => 60, 'compliance_status' => 'INCOMPLETE']);
    $instrumentId = $data['instrument_ids'][0];
    $measurement->instruments()->attach($instrumentId);
    unset($data['instrument_ids']);

    $this->actingAs($user)->get(route('measurements.create'))->assertDontSee('Alat Ukur yang Digunakan');
    $this->actingAs($user)->get(route('measurements.edit', $measurement))->assertDontSee('Alat Ukur yang Digunakan');
    $this->actingAs($user)->put(route('measurements.update', $measurement), $data)->assertSessionHasNoErrors()->assertRedirect();

    $this->assertDatabaseHas('measurement_instrument', ['measurement_id' => $measurement->id, 'instrument_id' => $instrumentId]);
});

it('preserves legacy area points on edit', function () {
    [$user, $room, $standard, $data] = airflowFixture();
    $standard->update(['min_ach' => 5.01]);
    $measurement = Measurement::create(['room_id' => $room->id, 'ward_standard_id' => $standard->id, 'user_id' => $user->id, 'measured_at' => now()->subMinute(), 'room_volume_m3' => 72, 'airflow_unit' => 'points', 'airflow_m3h' => 360, 'ach_value' => 5.01, 'compliance_status' => 'INCOMPLETE']);
    $point = $measurement->points()->create(['parameter' => 'airflow', 'value' => 1, 'area_m2' => 0.1]);

    $this->actingAs($user)->put(route('measurements.update', $measurement), $data + ['airflow_unit' => 'legacy'])->assertSessionHasNoErrors()->assertRedirect();

    $this->assertDatabaseHas('measurements', ['id' => $measurement->id, 'airflow_unit' => 'points', 'airflow_m3h' => 360, 'room_volume_m3' => 72, 'ach_value' => 5.01, 'ach_status' => 'PASS']);
    $this->assertDatabaseHas('measurement_points', ['id' => $point->id, 'area_m2' => 0.1, 'device_type' => null]);
});

it('preserves a null legacy ach rather than recalculating it', function () {
    [$user, $room, $standard, $data] = airflowFixture();
    $measurement = Measurement::create(['room_id' => $room->id, 'ward_standard_id' => $standard->id, 'user_id' => $user->id, 'measured_at' => now()->subMinute(), 'room_volume_m3' => 72, 'airflow_unit' => 'cfm', 'airflow_input' => 100, 'airflow_m3h' => 169.9, 'ach_value' => null, 'compliance_status' => 'INCOMPLETE']);

    $this->actingAs($user)->put(route('measurements.update', $measurement), $data + ['airflow_unit' => 'legacy'])->assertSessionHasNoErrors()->assertRedirect();

    $this->assertDatabaseHas('measurements', ['id' => $measurement->id, 'room_volume_m3' => 72, 'airflow_input' => 100, 'airflow_m3h' => 169.9, 'ach_value' => null, 'ach_status' => 'NOT_MEASURED']);
});

it('clears legacy airflow when explicitly marked not measured', function () {
    [$user, $room, $standard, $data] = airflowFixture();
    $measurement = Measurement::create(['room_id' => $room->id, 'ward_standard_id' => $standard->id, 'user_id' => $user->id, 'measured_at' => now()->subMinute(), 'room_volume_m3' => 60, 'airflow_unit' => 'cfm', 'airflow_input' => 100, 'airflow_m3h' => 169.9, 'compliance_status' => 'INCOMPLETE']);

    $this->actingAs($user)->put(route('measurements.update', $measurement), $data + ['airflow_unit' => ''])->assertSessionHasNoErrors()->assertRedirect();
    $this->assertDatabaseHas('measurements', ['id' => $measurement->id, 'airflow_unit' => null, 'airflow_input' => null, 'airflow_m3h' => null]);
});
