@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@section('content')
    <h2>Daftar Pengguna</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Peran</th>
        </tr>
        @foreach ($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->username }}</td>
                <td>{{ $user->role }}</td>
            </tr>
        @endforeach
    </table>
@endsection