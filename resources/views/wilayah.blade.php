
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Provinsi Indonesia</title>

    <link rel="stylesheet" href="{{ asset('css/pelanggan.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef3ee;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            color: #2a408a;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #2a408a;
            color: white;
        }

        tr:nth-child(even) {
            background: #f5f5f5;
        }
    </style>
</head>
<body>

@include('layouts.partials.nav')

    <div class="container">

        <h1>Data Provinsi Indonesia</h1>

        <p>
            Jumlah provinsi: {{ $jumlah }}
        </p>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>ID Provinsi</th>
                    <th>Nama Provinsi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($daftar as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['id'] }}</td>
                        <td>{{ $item['name'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>

</body>
</html>
