<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Riwayat Pesanan
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a href="/"
           class="navbar-brand fw-bold">

            D&W Screen Printing

        </a>

    </div>

</nav>

<!-- Content -->
<section class="py-5">

    <div class="container">

        <h2 class="mb-4 text-center">

            Riwayat Pesanan Customer

        </h2>

        <div class="card shadow border-0">

            <div class="card-body">

                <table class="table table-bordered align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>No</th>
                            <th>Layanan</th>
                            <th>Jumlah</th>
                            <th>Ukuran</th>
                            <th>Desain</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pesanans as $pesanan)

                        <tr>

                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                {{ $pesanan->layanan->nama_layanan }}
                            </td>

                            <td>
                                {{ $pesanan->jumlah }}
                            </td>

                            <td>
                                {{ $pesanan->ukuran }}
                            </td>

                            <td>

                                @if($pesanan->desain)

                                    <img src="{{ asset('storage/'.$pesanan->desain) }}"
                                         width="80"
                                         class="rounded">

                                @endif

                            </td>

                            <td>

                                @if($pesanan->status == 'Pending')

                                    <span class="badge bg-warning">

                                        Pending

                                    </span>

                                @elseif($pesanan->status == 'Diproses')

                                    <span class="badge bg-primary">

                                        Diproses

                                    </span>

                                @else

                                    <span class="badge bg-success">

                                        Selesai

                                    </span>

                                @endif

                            </td>

                        </tr>

                        @empty

                        <tr>

                            <td colspan="6"
                                class="text-center">

                                Belum ada pesanan

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>

</body>
</html>