@extends('layouts.app')

@section('title', 'Rental Alat Olahraga')

@section('content')
    <h2>Data Perlengkapan Olahraga</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Alat</th>
            <th>Kategori</th>
            <th>Tarif Sewa</th>
            @auth
                <th>Aksi</th>
            @endauth
        </tr>

        @forelse ($peralatan as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama_alat }}</td>
                <td>{{ $item->kategori }}</td>
                <td>Rp{{ number_format($item->tarif_sewa, 0, ',', '.') }} / jam</td>
                @auth
                    <td>
                        <div class="aksi">
                            @can('update', $item)
                                <a class="btn btn-sm" href="{{ route('peralatan.edit', $item) }}">Edit</a>
                            @endcan

                            @can('delete', $item)
                                <form action="{{ route('peralatan.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-merah">Hapus</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                @endauth
            </tr>
        @empty
            <tr>
                <td colspan="5">Belum ada data peralatan.</td>
            </tr>
        @endforelse
    </table>

    @if (auth()->user()?->hasRole('admin', 'petugas'))
        <div class="kanan">
            <a class="btn" href="{{ route('peralatan.create') }}">Tambah Peralatan</a>
        </div>
    @endif
@endsection