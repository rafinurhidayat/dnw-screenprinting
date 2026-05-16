<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>D&W Screen Printing</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <a class="navbar-brand fw-bold" href="#">
                D&W Screen Printing
            </a>

            <div class="text-white">
                Admin Panel
            </div>

        </div>

    </nav>

    <div class="container-fluid">

        <div class="row">

            <!-- Sidebar -->
            <div class="col-md-2 bg-light vh-100 p-3">

                <h5>Menu</h5>

                <hr>

                <ul class="nav flex-column">

                    <!-- Dashboard -->
                    <li class="nav-item mb-2">

                        <a href="/dashboard"
                           class="nav-link text-dark">

                            Dashboard

                        </a>

                    </li>

                    <!-- Data Layanan -->
                    <li class="nav-item mb-2">

                        <a href="/layanan"
                           class="nav-link text-dark">

                            Data Layanan

                        </a>

                    </li>

                    <!-- Data Pesanan -->
                    <li class="nav-item mb-2">

                        <a href="/pesanan"
                           class="nav-link text-dark">

                            Data Pesanan

                        </a>

                    </li>

                    <!-- Galeri -->
                    <li class="nav-item mb-2">

                        <a href="/galeri"
                           class="nav-link text-dark">

                            Galeri

                        </a>

                    </li>

                </ul>

            </div>

            <!-- Content -->
            <div class="col-md-10 p-4">

                @yield('content')

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>