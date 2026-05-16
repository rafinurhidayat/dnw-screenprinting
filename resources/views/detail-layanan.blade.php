<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        {{ $layanan->nama_layanan }}
    </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a href="/"
           class="navbar-brand">

            D&W Screen Printing

        </a>

    </div>

</nav>

<!-- Detail -->
<section class="py-5">

    <div class="container">

        <div class="row">

            <!-- Gambar -->
            <div class="col-md-6">

                <img src="{{ asset('storage/'.$layanan->gambar) }}"
                     class="img-fluid rounded shadow">

            </div>

            <!-- Detail -->
            <div class="col-md-6">

                <h2 class="fw-bold mb-3">

                    {{ $layanan->nama_layanan }}

                </h2>

                <p>

                    {{ $layanan->deskripsi }}

                </p>

                <h4 class="text-primary mb-4">

                    Rp {{ number_format($layanan->harga) }}

                </h4>

                <!-- Keunggulan -->
                <div class="mb-4">

                    <h5>Keunggulan</h5>

                    <ul>

                        <li>Kualitas premium</li>
                        <li>Tahan lama</li>
                        <li>Bisa custom desain</li>
                        <li>Full color printing</li>

                    </ul>

                </div>

                <!-- ================================= -->
                <!-- TABEL JASA SABLON -->
                <!-- ================================= -->

                @if($layanan->nama_layanan == 'Jasa Sablon Kaos Custom')

                <div class="mb-4">

                    <h5>Daftar Harga</h5>

                    <table class="table table-bordered">

                        <thead class="table-dark">

                            <tr>

                                <th>Jumlah</th>
                                <th>Kain</th>
                                <th>Sablon</th>
                                <th>Harga</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>1-12</td>
                                <td>Combed 24s</td>
                                <td>Plastisol</td>
                                <td>80.000</td>

                            </tr>

                            <tr>

                                <td>24+</td>
                                <td>Combed 30s</td>
                                <td>Rubber</td>
                                <td>70.000</td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                @endif

                <!-- ================================= -->
                <!-- TABEL SUBLIM -->
                <!-- ================================= -->

                @if($layanan->nama_layanan == 'Jasa Sublime Jersey Printing')

                <div class="mb-4">

                    <h5>Daftar Harga</h5>

                    <table class="table table-bordered">

                        <thead class="table-dark">

                            <tr>

                                <th>Jumlah</th>

                                <th>Jenis Kain</th>

                                <th>Jenis Printing</th>

                                <th>Harga</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>1-12</td>

                                <td>Bahan Hyget</td>

                                <td>Sublim</td>

                                <td>120.000</td>

                            </tr>

                            <tr>

                                <td>24+</td>

                                <td>Bahan Milano</td>

                                <td>Sublim</td>

                                <td>135.000</td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                @endif

                <!-- ================================= -->
                <!-- TABEL BORDIR -->
                <!-- ================================= -->

                @if($layanan->nama_layanan == 'Jasa Bordir Segala Jenis Seragam')

                <div class="mb-4">

                    <h5>Daftar Harga</h5>

                    <table class="table table-bordered">

                        <thead class="table-dark">

                            <tr>

                                <th>Jumlah</th>

                                <th>Jenis Kain</th>

                                <th>Jenis Bordir</th>

                                <th>Harga</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>1-12</td>

                                <td>American Drill</td>

                                <td>Bordir Komputer</td>

                                <td>150.000</td>

                            </tr>

                            <tr>

                                <td>24+</td>

                                <td>Nagata Drill</td>

                                <td>Bordir Komputer</td>

                                <td>145.000</td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                @endif

                <!-- Tombol Pesan -->
                <a href="/pesanan/create?layanan={{ $layanan->id }}"
                   class="btn btn-success btn-lg">

                    Pesan Sekarang

                </a>

            </div>

        </div>

    </div>

</section>

</body>
</html>