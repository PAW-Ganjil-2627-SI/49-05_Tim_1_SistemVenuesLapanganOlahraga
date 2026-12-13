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
                        @can('update', $item)
                            <a href="{{ route('peralatan.edit', $item) }}">Edit</a>
                        @endcan

                        @can('delete', $item)
                            <form action="{{ route('peralatan.destroy', $item) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="link-btn">Hapus</button>
                            </form>
                        @endcan
                    </td>
                @endauth
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center;">Belum ada data peralatan.</td>
            </tr>
        @endforelse
    </table>

    @auth
        <div class="kanan">
            <a class="btn" href="{{ route('peralatan.create') }}">Tambah Peralatan</a>
        </div>
    @endauth
@endsection