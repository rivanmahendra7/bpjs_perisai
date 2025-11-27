<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title><?= $title ?></title>
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <link rel="icon" href="/assets/img/logo.png" type="image/x-icon" />

    <!-- Fonts and icons -->
    <script src="/assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
        WebFont.load({
            google: {
                "families": ["Open+Sans:300,400,600,700"]
            },
            custom: {
                "families": ["Flaticon", "Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands"],
                urls: ['/assets/css/fonts.css']
            },
            active: function() {
                sessionStorage.fonts = true;
            }
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/azzara.min.css">

    <link rel="stylesheet" href="/assets/js/plugin/sweetalert2/sweetalert2.min.css">

    <script src="https://cdn.jsdelivr.net/npm/pace-js@latest/pace.min.js"></script>
    <link rel="stylesheet" type="text/css" href="/assets/js/plugin/pacejs/minimal.css">
    <link rel="stylesheet" type="text/css" href="/assets/js/plugin/izitoast/izitoast.min.css">

    <link rel="stylesheet" href="/assets/css/custom.css">
</head>

<body>
    <div class="wrapper">
        <!--
			Tip 1: You can change the background color of the main header using: data-background-color="blue | purple | light-blue | green | orange | red"
		-->
        <div class="main-header" data-background-color="light-blue">
            <!-- Logo Header -->
            <div class="logo-header">

                <a href="<?= base_url('admin'); ?>" class="logo">
                    <img src="/assets/img/bpjs.png" width="150" height="40" alt="navbar brand" class="navbar-brand">
                </a>
                <button class="navbar-toggler sidenav-toggler ml-auto" type="button" data-toggle="collapse" data-target="collapse" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon">
                        <i class="fa fa-bars"></i>
                    </span>
                </button>
                <button class="topbar-toggler more"><i class="fa fa-ellipsis-v"></i></button>
                <div class="navbar-minimize">
                    <button class="btn btn-minimize btn-rounded">
                        <i class="fa fa-bars"></i>
                    </button>
                </div>
            </div>
            <!-- End Logo Header -->

            <!-- Navbar Header -->
            <nav class="navbar navbar-header navbar-expand-lg">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item dropdown hidden-caret">
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                                <div class="avatar-sm">
                                    <img src="/assets/img/profile.png" alt="..." class="avatar-img rounded-circle">
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <li>
                                    <div class="user-box">
                                        <div class="u-text">
                                            <h4><?= session('username'); ?></h4>
                                            <p class="text-muted"><?= session('role'); ?></p>
                                        </div>
                                    </div>
                                </li>
                                <li>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="/profil">Profil Saya</a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">Logout</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
            <!-- End Navbar -->
        </div>

        <!-- Sidebar -->
        <div class="sidebar">

            <div class="sidebar-background"></div>
            <div class="sidebar-wrapper scrollbar-inner">
                <div class="sidebar-content">
                    <div class="user">
                        <div class="avatar-sm float-left mr-2">
                            <img src="/assets/img/profile.png" alt="..." class="avatar-img rounded-circle">
                        </div>
                        <div class="info">
                            <a href="<?= base_url('admin/profil'); ?>">
                                <span>
                                    <?= session('username') ?>
                                    <span class="user-level"><?= ucfirst(session('role')) ?></span>
                                </span>
                            </a>
                        </div>
                    </div>
                    <ul class="nav">
                        <li class="nav-item">
                            <a href="/home">
                                <i class="fas fa-home"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/iuran">
                                <i class="fas fa-dollar-sign"></i>
                                <p>Iuran</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/akuisisi">
                                <i class="fa fa-handshake"></i>
                                <p>Akuisisi</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/insentif">
                                <i class="fa fa-money-bill"></i>
                                <p>Insentif</p>
                            </a>
                        </li>
                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section">DATA MASTER</h4>
                        </li>
                        <li class="nav-item">
                            <a href="/kantor_perisai">
                                <i class="fas fa-building"></i>
                                <p>Kantor Perisai</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/perisai">
                                <i class="fas fa-shield-alt"></i>
                                <p>Perisai</p>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a href="/periode">
                                <i class="fas fa-calendar-alt"></i>
                                <p>Periode</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= base_url('/users') ?>">
                                <i class="fas fa-user-cog"></i>
                                <p>Users</p>
                            </a>
                        </li>

                        <li class="nav-section">
                            <span class="sidebar-mini-icon">
                                <i class="fa fa-ellipsis-h"></i>
                            </span>
                            <h4 class="text-section"></h4>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- End Sidebar -->

        <!-- Logout Modal-->
        <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">Are you sure want to logout?</div>
                    <div class="modal-footer">
                        <a class="btn btn-primary" href="<?= base_url('logout'); ?>">Logout</a>
                        <button class="btn btn-danger" type="button" data-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- content -->
        <?= $this->renderSection('content'); ?>
        <!-- /content -->
    </div>
    <!--   Core JS Files   -->
    <script src="/assets/js/core/jquery.3.2.1.min.js"></script>
    <script src="/assets/js/core/popper.min.js"></script>
    <script src="/assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery UI -->
    <script src="/assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js"></script>
    <script src="/assets/js/plugin/jquery-ui-touch-punch/jquery.ui.touch-punch.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="/assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Moment JS -->
    <script src="/assets/js/plugin/moment/moment.min.js"></script>
    <script src="/assets/js/plugin/moment/locales.min.js"></script>

    <!-- Chart JS -->
    <script src="/assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="/assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="/assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="/assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="/assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- Bootstrap Toggle -->
    <script src="/assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="/assets/js/plugin/jqvmap/jquery.vmap.min.js"></script>
    <script src="/assets/js/plugin/jqvmap/maps/jquery.vmap.world.js"></script>

    <!-- Google Maps Plugin -->
    <script src="/assets/js/plugin/gmaps/gmaps.js"></script>

    <!-- Sweet Alert -->
    <script src="/assets/js/plugin/sweetalert2/sweetalert2.min.js"></script>

    <script src="/assets/js/plugin/izitoast/izitoast.min.js"></script>

    <!-- Azzara JS -->
    <script src="/assets/js/ready.min.js"></script>

    <script src="/assets/js/plugin/autonumeric/AutoNumeric-4.5.4.js"></script>

    <!-- Custom JS Asal -->
    <script>
        window.setTimeout(function() {
            $("#close_alert").fadeTo(500, 0).slideUp(500, function() {
                $(this).remove();
            });
        }, 3000);

        $('#add-row').DataTable({
            "pageLength": 10,
        });

        $('#add-row2').DataTable({
            "pageLength": 10,
        });

        $('#add-row3').DataTable({
            "pageLength": 10,
        });

        $('#add-row4').DataTable({
            "pageLength": 10,
        });

        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });


        // activate navbarside
        var url = $(location).attr('href').split("/").splice(0, 5).join("/");
        var segments = url.split('/');
        var base_url = segments[1] + '/' + segments[2];
        var segment1 = segments[3];
        var aa = $('a[href*="/' + segment1 + '"]');
        aa.parent().addClass("active")
        // aa.parent().parent().parent().addClass("active")
    </script>

    <script src="/assets/js/custom.js"></script>
    <?php if (isset($js)) { ?>
        <script src="/assets/js/<?= $js ?>"></script>
    <?php } ?>
</body>

</html>