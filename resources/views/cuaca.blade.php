@extends('layouts.lapangan')

@section('title', 'Prakiraan Cuaca')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/cuaca.css') }}">

    <div class="header">
        <h1>Prakiraan Cuaca</h1>
        <p>
            Desa {{ $lokasi['desa'] }}, Kec. {{ $lokasi['kecamatan'] }},
            {{ $lokasi['kotkab'] }}, {{ $lokasi['provinsi'] }}
        </p>
    </div>

    @php
        $sekarang = $prakiraan[0][0] ?? null;
    @endphp

    @if ($sekarang)
        @php
            $hujan = $sekarang['tp'] > 0 || $sekarang['weather'] >= 60;
        @endphp
        <div class="kotak">
            <h2>Cuaca Terdekat</h2>
            <div class="cuaca-sorot">
                <img src="{{ $sekarang['image'] }}" alt="{{ $sekarang['weather_desc'] }}">
                <div>
                    <div class="cuaca-suhu">{{ $sekarang['t'] }}°C</div>
                    <div class="cuaca-desc">{{ $sekarang['weather_desc'] }}</div>
                    <span class="chip">Kelembapan {{ $sekarang['hu'] }}%</span>
                    <span class="chip">Angin {{ $sekarang['ws'] }}</span>
                    <span class="chip">Hujan {{ $sekarang['tp'] }} mm</span>
                    <br>
                    @if ($hujan)
                        <span class="saran saran-no">Kurang cocok untuk lapangan outdoor, ada potensi hujan</span>
                    @else
                        <span class="saran saran-ok">Cocok untuk bermain di lapangan outdoor</span>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @foreach ($prakiraan as $hari)
        <div class="kotak">
            <h2>
                {{ \Carbon\Carbon::parse($hari[0]['local_datetime'])->locale('id')->translatedFormat('l, d F Y') }}
            </h2>
            <div class="jam-wrap">
                @foreach ($hari as $jam)
                    @php
                        $adaHujan = $jam['tp'] > 0 || $jam['weather'] >= 60;
                    @endphp
                    <div class="jam-kartu">
                        <div class="jam-waktu">{{ \Carbon\Carbon::parse($jam['local_datetime'])->format('H:i') }}</div>
                        <img src="{{ $jam['image'] }}" alt="{{ $jam['weather_desc'] }}">
                        <div class="jam-suhu">{{ $jam['t'] }}°C</div>
                        <div class="jam-ket">{{ $jam['weather_desc'] }}</div>
                        <span class="jam-hujan {{ $adaHujan ? 'hujan-ya' : 'hujan-tidak' }}">
                            {{ $adaHujan ? 'Hujan '.$jam['tp'].' mm' : 'Tanpa hujan' }}
                        </span>
                        <div class="jam-ket jam-lembap">Lembap {{ $jam['hu'] }}%</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    <p class="sumber">Sumber data: BMKG (api.bmkg.go.id)</p>
@endsection