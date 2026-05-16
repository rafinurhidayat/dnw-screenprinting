<!DOCTYPE html>
<html>
<head>

    <title>Laporan Pesanan</title>

    <style>

        body{
            font-family: Arial, sans-serif;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:20px;
        }

        table, th, td{
            border:1px solid black;
        }

        th, td{
            padding:10px;
            text-align:left;
        }

        h2{
            text-align:center;
        }

    </style>

</head>

<body>

    <h2>
        Laporan Pesanan
    </h2>

    <table>

        <thead>

            <tr>

                <th>No</th>
                <th>Customer</th>
                <th>Layanan</th>
                <th>Jumlah</th>
                <th>Ukuran</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($pesanans as $pesanan)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ $pesanan->user->name }}</td>

                <td>{{ $pesanan->layanan->nama_layanan }}</td>

                <td>{{ $pesanan->jumlah }}</td>

                <td>{{ $pesanan->ukuran }}</td>

                <td>{{ $pesanan->status }}</td>

            </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>