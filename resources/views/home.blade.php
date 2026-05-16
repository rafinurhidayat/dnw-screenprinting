<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>D&W Screen Printing</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold d-flex align-items-center"
           href="/">

            <img src="{{ asset('images/logo dnw.png') }}"
                 alt="Logo"
                 width="45"
                 height="45"
                 class="rounded-circle me-2"
                 style="object-fit: cover;">

            D&W Screen Printing

        </a>

        <!-- Toggle Mobile -->
        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse"
             id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">

                    <a class="nav-link"
                       href="#galeri">

                        Galeri

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="#layanan">

                        Layanan

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="#tentang">

                        Tentang

                    </a>

                </li>

                <li class="nav-item">

                    <a class="nav-link"
                       href="#kontak">

                        Kontak

                    </a>

                </li>

                <!-- Riwayat Pesanan -->
                <li class="nav-item">

                    <a class="nav-link"
                       href="/riwayat-pesanan">

                        Riwayat Pesanan

                    </a>

                </li>

                <!-- Login -->
                <li class="nav-item">

                    <a href="/login"
                       class="btn btn-warning ms-3">

                        Login Admin

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>

<!-- Hero -->
<section class="bg-dark text-white py-5">

    <div class="container">

        <div class="row align-items-center">

            <div class="col-md-6">

                <h1 class="fw-bold mb-4">

                    Jasa Sablon & Printing Berkualitas

                </h1>

                <p class="mb-4">

                    Melayani sablon kaos, jersey sublim,
                    bordir, dan custom printing dengan
                    kualitas terbaik.

                </p>

                <a href="#layanan"
                   class="btn btn-warning btn-lg">

                    Lihat Layanan

                </a>

            </div>

            <div class="col-md-6 text-center">

                <img src="{{ asset('images/logo dnw.png') }}"
                     class="img-fluid rounded-circle shadow-lg"
                     style="
                     width: 320px;
                     height: 320px;
                     object-fit: cover;
                     border: 8px solid white;
                    ">

            </div>

        </div>

    </div>

</section>

<!-- Layanan -->
<section id="layanan"
         class="py-5">

    <div class="container">

        <h2 class="text-center mb-5">

            Layanan Kami

        </h2>

        <div class="row">

            @foreach($layanans as $layanan)

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow border-0">

                    @if($layanan->gambar)

                        <img src="{{ asset('storage/'.$layanan->gambar) }}"
                             class="card-img-top"
                             style="height:250px; object-fit:cover;">

                    @endif

                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title fw-bold">

                            {{ $layanan->nama_layanan }}

                        </h5>

                        <p class="text-muted">

                            {{ $layanan->deskripsi }}

                        </p>

                        <h5 class="text-primary mb-4">

                            Rp {{ number_format($layanan->harga) }}

                        </h5>

                        <div class="mt-auto">

                            <a href="/detail-layanan/{{ $layanan->id }}"
                               class="btn btn-dark w-100">

                                Detail Layanan

                            </a>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!-- Galeri -->
<section id="galeri"
         class="bg-light py-5">

    <div class="container">

        <h2 class="text-center mb-5 fw-bold">

            Galeri Hasil Produksi

        </h2>


        <!-- ================= JERSEY ================= -->
        <div class="text-center mb-4">

            <button class="btn btn-danger px-4 fw-bold rounded-pill">

                Jersey

            </button>

        </div>

        <div class="row">

            @foreach($galeris->where('kategori', 'Jersey') as $galeri)

            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img src="{{ asset('storage/'.$galeri->gambar) }}"
                         class="card-img-top"
                         style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5 class="text-center fw-semibold">

                            {{ $galeri->judul }}

                        </h5>

                    </div>

                </div>

            </div>

            @endforeach

        </div>


        <!-- ================= SABLON ================= -->
        <div class="text-center mt-5 mb-4">

            <button class="btn btn-dark px-4 fw-bold rounded-pill">

                Sablon

            </button>

        </div>

        <div class="row">

            @foreach($galeris->where('kategori', 'Sablon') as $galeri)

            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img src="{{ asset('storage/'.$galeri->gambar) }}"
                         class="card-img-top"
                         style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5 class="text-center fw-semibold">

                            {{ $galeri->judul }}

                        </h5>

                    </div>

                </div>

            </div>

            @endforeach

        </div>


        <!-- ================= BORDIR ================= -->
        <div class="text-center mt-5 mb-4">

            <button class="btn btn-primary px-4 fw-bold rounded-pill">

                Bordir Komputer

            </button>

        </div>

        <div class="row">

            @foreach($galeris->where('kategori', 'Bordir') as $galeri)

            <div class="col-md-4 mb-4">

                <div class="card shadow border-0 h-100">

                    <img src="{{ asset('storage/'.$galeri->gambar) }}"
                         class="card-img-top"
                         style="height:250px; object-fit:cover;">

                    <div class="card-body">

                        <h5 class="text-center fw-semibold">

                            {{ $galeri->judul }}

                        </h5>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!-- Tentang -->
<section id="tentang"
         class="bg-light py-5">

    <div class="container text-center">

        <h2 class="mb-4">

           <!-- Tentang -->
<section id="tentang"
         class="bg-light py-5">

    <div class="container">

        <h2 class="text-center mb-5 fw-bold">

            Tentang Kami

        </h2>

        <div class="row justify-content-center">

            <div class="col-md-10">

                <div class="bg-white p-5 rounded shadow-sm">

                    <p class="text-secondary"
                       style="
                       text-align: justify;
                       line-height: 32px;
                       font-size: 17px;
                    ">

                        <strong>D&W Screen Printing</strong>
                        berdiri pada tanggal
                        <strong>1 Agustus 2018</strong>,
                        berawal dari usaha konveksi kecil-kecilan
                        yang dibangun dengan semangat,
                        kerja keras, dan keinginan untuk
                        menghadirkan produk pakaian berkualitas
                        bagi setiap pelanggan.

                        Dengan peralatan sederhana dan proses
                        produksi yang masih terbatas,
                        D&W Screen Printing mulai melayani
                        pembuatan kaos sablon untuk kebutuhan
                        komunitas, sekolah, organisasi,
                        hingga usaha lokal di berbagai daerah.

                        <br><br>

                        Seiring berkembangnya waktu dan
                        meningkatnya kepercayaan pelanggan,
                        D&W Screen Printing terus melakukan
                        pengembangan dalam kualitas produksi
                        dan pelayanan.

                        Kini, kami tidak hanya melayani
                        sablon kaos saja, tetapi juga menyediakan
                        berbagai produk apparel seperti
                        <strong>
                            Kaos Sablon, Polo Shirt,
                            Work Shirt, Kemeja PDH,
                            Custom Hoodie, hingga
                            Jersey Sublim
                        </strong>
                        dengan desain yang dapat disesuaikan
                        sesuai kebutuhan pelanggan.

                        Setiap produk dikerjakan menggunakan
                        bahan pilihan serta proses produksi
                        yang detail untuk menghasilkan kualitas
                        yang nyaman digunakan, awet,
                        dan memiliki hasil sablon maupun printing
                        yang tajam dan berkualitas.

                        <br><br>

                        Hingga saat ini,
                        <strong>D&W Screen Printing</strong>
                        berkomitmen untuk terus menjadi partner
                        terpercaya dalam bidang konveksi dan
                        custom apparel dengan mengutamakan kualitas,
                        ketepatan waktu pengerjaan,
                        serta kepuasan pelanggan.

                        Bagi kami, setiap desain memiliki nilai
                        dan cerita tersendiri, sehingga kami selalu
                        berusaha memberikan hasil terbaik agar setiap
                        produk yang dibuat dapat tampil lebih
                        profesional, menarik, dan berkesan
                        bagi setiap pelanggan.

                    </p>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Kontak -->
<section id="kontak"
         class="py-5 bg-white">

    <div class="container">

        <h2 class="text-center fw-bold mb-5">

            Hubungi Kami

        </h2>

        <div class="row justify-content-center g-4">

            <!-- ================= KOTAK KIRI ================= -->
            <div class="col-lg-4 col-md-6">

                <div class="bg-light p-4 rounded-4 shadow-sm h-100 border">

                    <h4 class="fw-bold mb-4 text-center">

                        Sosial Media

                    </h4>

                    <!-- WhatsApp -->
<a href="https://wa.me/6285694014300"
   target="_blank"
   class="text-decoration-none">

    <div class="d-flex align-items-center p-3 rounded-4 mb-3 bg-white shadow-sm">

        <img src="https://cdn-icons-png.flaticon.com/512/733/733585.png"
             width="38"
             class="me-3">

        <!-- REVISI DISINI -->
        <div style="
             width:100%;
             overflow:hidden;
             ">

            <h6 class="fw-bold text-dark mb-1"
                style="
                font-size:15px;
                margin-left:2px;
                ">

                WhatsApp

            </h6>

            <p class="text-muted mb-0"
               style="
               font-size:14px;
               line-height:20px;
               ">

                085694014300

            </p>

        </div>

    </div>

</a>


<!-- Instagram -->
<a href="https://instagram.com/dnwscreenprinting"
   target="_blank"
   class="text-decoration-none">

    <div class="d-flex align-items-center p-3 rounded-4 mb-3 bg-white shadow-sm">

        <img src="https://cdn-icons-png.flaticon.com/512/2111/2111463.png"
             width="38"
             class="me-3">

        <!-- REVISI DISINI -->
        <div style="
             width:100%;
             overflow:hidden;
             ">

            <h6 class="fw-bold text-dark mb-1"
                style="
                font-size:15px;
                margin-left:2px;
                ">

                Instagram

            </h6>

            <p class="text-muted mb-0"
               style="
               font-size:14px;
               line-height:20px;
               ">

                @dnwscreenprinting

            </p>

        </div>

    </div>

</a>


<!-- Email -->
<a href="mailto:dnwscreenprinting@gmail.com"
   class="text-decoration-none">

    <div class="d-flex align-items-center p-3 rounded-4 bg-white shadow-sm">

        <img src="https://cdn-icons-png.flaticon.com/512/732/732200.png"
             width="38"
             class="me-3">

        <!-- REVISI DISINI -->
        <div style="
             width:100%;
             overflow:hidden;
             ">

            <h6 class="fw-bold text-dark mb-1"
                style="
                font-size:15px;
                margin-left:2px;
                ">

                Email

            </h6>

            <p class="text-muted mb-0"
               style="
               font-size:14px;
               line-height:20px;
               ">

                dnwscreenprinting@gmail.com

            </p>

        </div>

    </div>

</a>

</div>

</div>


            <!-- ================= KOTAK TENGAH ================= -->
            <div class="col-lg-3 col-md-6">

                <div class="bg-light p-4 rounded-4 shadow-sm h-100 border text-center">

                    <h4 class="fw-bold mb-4">

                        Jam Operasional

                    </h4>

                    <div class="mb-4">

                        <h6 class="fw-bold mb-2"
                            style="font-size:15px;">

                            Senin - Jum'at

                        </h6>

                        <p class="text-muted mb-0"
                           style="font-size:16px;">

                            09.00 - 21.00 WIB

                        </p>

                    </div>

                    <div>

                        <h6 class="fw-bold mb-2"
                            style="font-size:15px;">

                            Sabtu & Minggu

                        </h6>

                        <p class="text-muted mb-0"
                           style="font-size:16px;">

                            09.00 - 19.00 WIB

                        </p>

                    </div>

                </div>

            </div>


            <!-- ================= KOTAK KANAN ================= -->
            <div class="col-lg-4 col-md-12">

                <div class="bg-light p-4 rounded-4 shadow-sm h-100 border">

                    <h4 class="fw-bold mb-4 text-center">

                        Lokasi Kami

                    </h4>

                    <a href="https://maps.app.goo.gl/SeGY4R1Fe1PnSMGX9"
                       target="_blank"
                       class="text-decoration-none text-dark">

                        <div class="text-center">

                            <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png"
                                 width="55"
                                 class="mb-3">

                            <p class="text-muted mb-4"
                               style="
                               line-height:28px;
                               font-size:14px;
                               ">

                                Jl. Dipati Unus,<br>
                                RT/RW 003/004,<br>
                                Kel. Cibodas,<br>
                                Kota Tangerang, Banten

                            </p>

                            <span class="btn btn-danger rounded-pill px-4 py-2"
                                  style="font-size:14px;">

                                Lihat Maps

                            </span>

                        </div>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3">

    © 2026 D&W Screen Printing

</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>