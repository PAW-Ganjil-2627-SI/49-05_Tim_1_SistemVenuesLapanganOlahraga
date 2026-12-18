@extends('layouts.lapangan')

@section('title', 'Pelanggan & Member')

@section('content')
    <div class="header">
        <h1>Pelanggan &amp; Member</h1>
        <p>Pengelolaan data pelanggan dan level member.</p>
    </div>

    <div class="kotak">
        <h2>Daftar Pelanggan</h2>

        <div style="overflow-x: auto;">
            <table class="tabel">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telp</th>
                        <th>Level</th>

                        @auth
                            <th>Aksi</th>
                        @endauth
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pelanggan as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->nama }}</td>
                            <td>{{ $row->email }}</td>
                            <td>{{ $row->nomor }}</td>
                            <td>{{ $row->levelmember }}</td>

                            @auth
                                <td>
                                    {{-- Edit untuk Admin dan Petugas --}}
                                    @can('update', $row)
                                        <a href="{{ route('pelanggan.edit', $row->id) }}"
                                           class="aksi aksi-edit">
                                            Edit
                                        </a>
                                    @endcan

                                    {{-- Hapus khusus Admin --}}
                                    @can('manage-pelanggan')
                                        <form action="{{ route('pelanggan.hapus', $row->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Yakin hapus data ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="aksi aksi-hapus">
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </td>
                            @endauth
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::check() ? 6 : 5 }}">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tombol tambah hanya untuk peran yang boleh mengaksesnya --}}
        @if (auth()->user()?->hasRole('admin', 'petugas'))
            <div class="tengah" style="margin-top: 20px;">
                <a href="{{ route('pelanggan.tambah') }}" class="tombol">
                    + Tambah Member
                </a>
            </div>
        @endif
    </div>
@endsection