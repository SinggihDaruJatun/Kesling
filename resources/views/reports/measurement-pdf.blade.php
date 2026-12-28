<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Laporan Pengukuran #{{ $measurement->id }}</title>
<style>body{font-family:sans-serif;font-size:12px;} table{width:100%;border-collapse:collapse;margin-top:12px;} th,td{border:1px solid #ccc;padding:6px;text-align:left;}</style>
</head>
<body>
    <h2>LAPORAN HASIL PEMANTAUAN LINGKUNGAN RUANGAN</h2>
    <p>Bangsal: {{ $measurement->room->ward->name }} | Kamar: {{ $measurement->room->name }} | Tanggal: {{ $measurement->measured_at->format('d/m/Y H:i') }}</p>
    <p>Status Kepatuhan: <strong>{{ $measurement->compliance_status->value }}</strong> | Status Verifikasi: {{ strtoupper($measurement->workflow_status->value) }}</p>
    <table>
        <thead><tr><th>Parameter</th><th>Hasil</th><th>Status</th></tr></thead>
        <tbody>
            <tr><td>Pencahayaan (Lux)</td><td>{{ $measurement->lux_value ?? '-' }}</td><td>{{ $measurement->lux_status->value }}</td></tr>
            <tr><td>Suhu (&deg;C)</td><td>{{ $measurement->temp_value ?? '-' }}</td><td>{{ $measurement->temp_status->value }}</td></tr>
            <tr><td>Kelembaban (% RH)</td><td>{{ $measurement->humidity_value ?? '-' }}</td><td>{{ $measurement->humidity_status->value }}</td></tr>
            <tr><td>Kebisingan (dBA)</td><td>{{ $measurement->noise_value ?? '-' }}</td><td>{{ $measurement->noise_status->value }}</td></tr>
            <tr><td>ACH</td><td>{{ $measurement->ach_value ?? '-' }}</td><td>{{ $measurement->ach_status->value }}</td></tr>
            <tr><td>Selisih Tekanan (Pa)</td><td>{{ $measurement->pressure_diff_pa ?? '-' }}</td><td>{{ $measurement->pressure_status->value }}</td></tr>
        </tbody>
    </table>
    <p style="margin-top:30px;">Petugas: {{ $measurement->user->name }} &nbsp;&nbsp;&nbsp; Verifikator: {{ $measurement->verifier?->name ?? '-' }}</p>
</body>
</html>
