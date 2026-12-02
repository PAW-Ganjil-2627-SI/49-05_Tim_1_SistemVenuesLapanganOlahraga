@extends('layouts.app')

@section('title', 'Prakiraan Cuaca')

@section('content')
    <h2>Prakiraan Cuaca</h2>

    @if (isset($error))
        <div class="alert alert-error">{{ $error }}</div>
    @else
        <p>
            Lokasi: <strong>{{ $lokasi['desa'] }}, {{ $lokasi['kecamatan'] }}, {{ $lokasi['kotkab'] }}</strong>
            ({{ $lokasi['provinsi'] }})
        </p>
        <p><small>Sumber data: BMKG. Prakiraan per 3 jam, waktu WIB.</small></p>

        <table>
            <tr>
                <th>Waktu</th>
                <th>Cuaca</th>
                <th>Suhu</th>
                <th>Kelembapan</th>
                <th>Hujan</th>
                <th>Angin</th>
                <th>Saran</th>
            </tr>

            @foreach ($prakiraan as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item['local_datetime'])->format('d/m H:i') }}</td>
                    <td>
                        <img src="{{ $item['image'] }}" alt="{{ $item['weather_desc'] }}" width="32"><br>
                        {{ $item['weather_desc'] }}
                    </td>
                    <td>{{ $item['t'] }}°C</td>
                    <td>{{ $item['hu'] }}%</td>
                    <td>{{ $item['tp'] }} mm</td>
                    <td>{{ $item['ws'] }} km/jam</td>
                    <td>{{ $item['tp'] > 0 ? 'Rawan hujan' : 'Cocok untuk main di luar' }}</td>
                </tr>
            @endforeach
        </table>
    @endif
@endsection