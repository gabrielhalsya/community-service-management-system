<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Pakandangan - @yield('title')</title>
        <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css"><!-- Custom fonts for this template -->
        <link href="css/sb-admin-2.min.css" rel="stylesheet"><!-- Custom styles for this template -->
        <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet"><!-- Custom styles for this page -->

        <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css"
        integrity="sha512-xodZBNTC5n17Xt2atTPuE1HxjVMSvLVW9ocqUKLsCC5CXdbqCmblAshOMAS6/keqq/sMZMZ19scR4PsZChSR7A=="
        crossorigin=""/>

        <script
        src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"
        integrity="sha512-XQoYMqMTK8LvdxXYG3nZ448hOEQiglfqkJs1NOQV44cWnUrBc8PkAOcXy20w0vlaXaVUearIOBhiXZ5V3ynxwA=="
        crossorigin=""></script>

    </head>

    <body id="page-top">
        <!-- Navbar -->
        <nav class="navbar navbar-expand navbar-dark bg-primary topbar mb-4 static-top shadow">
            <div class="container">
                <a class="navbar-brand" href="/">
                    <img src="/images/logo.png" width="28" height="30" class="mr-2 d-inline-block align-top">
                    Pakandangan
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="ProfilDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-layer-group fa-sm fa-fw mr-2"></i>
                                <span class="mr-2 d-none d-lg-inline">Profil Nagari</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="ProfilDropdown">
                                <a class="dropdown-item" href="/rt">
                                    Rumah Tangga
                                </a>
                                <a class="dropdown-item" href="/individu">
                                    Individu
                                </a>
                            </div>
                        </li>

                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="DataDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-pray fa-sm fa-fw mr-2"></i>
                                <span class="mr-2 d-none d-lg-inline">Data Penduduk</span>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="DataDropdown">
                                <a class="dropdown-item" href="/penduduk">
                                    Penduduk
                                </a>
                                <a class="dropdown-item" href="/kk">
                                    Keluarga
                                </a>
                            </div>
                        </li>
                        {{-- <li class="nav-item">
                            <a class="nav-link" href="/peta">
                                <i class="fas fa-map fa-sm fa-fw mr-2"></i>
                                <span class="mr-2 d-none d-lg-inline">Peta</span>
                            </a>
                        </li> --}}
                        <div class="topbar-divider d-none d-sm-block"></div>
                        <li class="nav-item">
                            <a class="nav-link" href="/login">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i>
                                <span class="mr-2 d-none d-lg-inline">Logout</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- End of Navbar -->

        <!-- Main Content -->
        <div id="content wrapper">
            <!-- Begin Page Content -->
           @yield('content')
           <!-- End of Page Content -->
        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>&copy; Wali Nagari Pakandangan 2021</span>
                </div>
            </div>
        </footer>
        <!-- End of Footer -->

        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Bootstrap core JavaScript-->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

        <!-- Core plugin JavaScript-->
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

        <!-- Custom scripts for all pages-->
        <script src="js/sb-admin-2.min.js"></script>

        <!-- Page level plugins -->
        <script src="vendor/datatables/jquery.dataTables.min.js"></script>
        <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

        <!-- Page level custom scripts -->
        <script src="js/demo/datatables-demo.js"></script>

    </body>

</html>
