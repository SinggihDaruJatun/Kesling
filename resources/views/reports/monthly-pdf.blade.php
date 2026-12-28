<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Laporan Bulanan {{ $month->format('Y-m') }}</title>
<style>body{font-family:sans-serif;font-size:11px;} table{width:100%;border-collapse:collapse;margin-top:12px;} th,td{border:1px solid #ccc;padding:5px;text-align:left;}</style>
</head>
<body>
    <h2>LAPORAN BULANAN PEMANTAUAN LINGKUNGAN RUANGAN RS ({{ $month->translatedFormat('F Y') }})</h2>
    <table>
        <thead><tr><th>Tanggal</th><th>Bangsal</th><th>Kamar</th><th>Lux</th><th>Suhu</th><th>RH</th><th>Bising</th><th>ACH</th><th>Tekanan</th><th>Status</th></tr></thead>
        <tbody>
            @foreach($measurements as $m)
                <tr>
                    <td>{{ $m->measured_at->format('d/m/Y') }}</td>
                    <td>{{ $m->room->ward->name }}</td>
                    <td>{{ $m->room->name }}</td>
                    <td>{{ $m->lux_value ?? '-' }}</td>
                    <td>{{ $m->temp_value ?? '-' }}</td>
                    <td>{{ $m->humidity_value ?? '-' }}</td>
                    <td>{{ $m->noise_value ?? '-' }}</td>
                    <td>{{ $m->ach_value ?? '-' }}</td>
                    <td>{{ $m->pressure_diff_pa ?? '-' }}</td>
                    <td>{{ $m->compliance_status->value }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
