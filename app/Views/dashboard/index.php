<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Dashboard - APMC System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="shortcut icon" href="<?= base_url('app/assets/images/favicon.ico') ?>">
    <link href="<?= base_url('app/assets/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('app/assets/css/icons.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('app/assets/css/theme.min.css') ?>" rel="stylesheet" type="text/css" />
</head>

<body>
    <!-- Begin page -->
    <div id="wrapper">

        <!-- Topbar Start -->
        <div class="navbar-custom">
            <div class="container-fluid">
                <ul class="list-unstyled topnav-menu float-end mb-0">
                    <li class="dropdown notification-list topbar-dropdown">
                        <a class="nav-link dropdown-toggle nav-user me-0" data-bs-toggle="dropdown" href="#" role="button">
                            <img src="<?= base_url('app/assets/images/users/avatar-1.jpg') ?>" alt="user-image" class="rounded-circle">
                            <span class="pro-user-name ms-1">
                                <?= session()->get('user_name') ?> <i class="mdi mdi-chevron-down"></i>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                            <a href="<?= base_url('auth/logout') ?>" class="dropdown-item notify-item">
                                <i class="fe-log-out"></i>
                                <span>Logout</span>
                            </a>
                        </div>
                    </li>
                </ul>

                <!-- LOGO -->
                <div class="logo-box">
                    <a href="<?= base_url('dashboard') ?>" class="logo logo-dark">
                        <span class="logo-sm">
                            <span class="logo-lg-text-light">APMC</span>
                        </span>
                        <span class="logo-lg">
                            <span class="logo-lg-text-light">APMC System</span>
                        </span>
                    </a>
                </div>

                <ul class="list-unstyled topnav-menu topnav-menu-left mb-0">
                    <li>
                        <button class="button-menu-mobile">
                            <i class="fe-menu"></i>
                        </button>
                    </li>
                </ul>

                <div class="clearfix"></div>
            </div>
        </div>
        <!-- end Topbar -->

        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">
            <div class="h-100">
                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <ul id="side-menu">
                        <li class="menu-title">Navigation</li>

                        <li>
                            <a href="<?= base_url('dashboard') ?>">
                                <i class="mdi mdi-view-dashboard-outline"></i>
                                <span> Dashboard </span>
                            </a>
                        </li>

                        <li class="menu-title mt-2">Management</li>

                        <li>
                            <a href="#users">
                                <i class="mdi mdi-account-multiple-outline"></i>
                                <span> Users </span>
                            </a>
                        </li>

                        <li>
                            <a href="#reports">
                                <i class="mdi mdi-chart-line"></i>
                                <span> Reports </span>
                            </a>
                        </li>

                        <li>
                            <a href="#settings">
                                <i class="mdi mdi-cog-outline"></i>
                                <span> Settings </span>
                            </a>
                        </li>
                    </ul>
                </div>
                <!-- End Sidebar -->

                <div class="clearfix"></div>
            </div>
        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->
        <div class="content-page">
            <div class="content">
                <!-- Start Content-->
                <div class="container-fluid">

                    <!-- start page title -->
                    <div class="row">
                        <div class="col-12">
                            <div class="page-title-box">
                                <h4 class="page-title">Dashboard</h4>
                            </div>
                        </div>
                    </div>
                    <!-- end page title -->

                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-1 mt-1">
                                                <span>150</span>
                                            </h4>
                                            <p class="mb-0">Total Users</p>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-soft-primary text-primary rounded">
                                                <i class="mdi mdi-account-multiple font-20"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-1 mt-1">
                                                <span>₹2,50,000</span>
                                            </h4>
                                            <p class="mb-0">Total Revenue</p>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-soft-success text-success rounded">
                                                <i class="mdi mdi-currency-inr font-20"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-1 mt-1">
                                                <span>75</span>
                                            </h4>
                                            <p class="mb-0">Active Traders</p>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-soft-info text-info rounded">
                                                <i class="mdi mdi-store font-20"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h4 class="mb-1 mt-1">
                                                <span>45</span>
                                            </h4>
                                            <p class="mb-0">Pending Orders</p>
                                        </div>
                                        <div class="avatar-sm">
                                            <span class="avatar-title bg-soft-warning text-warning rounded">
                                                <i class="mdi mdi-clock-outline font-20"></i>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Welcome Card -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <h4 class="header-title mb-3">Welcome to APMC Dashboard</h4>
                                    <p class="text-muted">
                                        This is your central hub for managing all APMC operations.
                                        You can monitor users, track revenues, manage traders, and view pending orders.
                                    </p>
                                    <p class="text-muted mb-0">
                                        Use the sidebar navigation to access different sections of the system.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            © 2025 APMC System
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->

        </div>
        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
<!-- END wrapper -->

    <!-- Vendor js -->
    <script src="<?= base_url('app/assets/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('app/assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('app/assets/js/simplebar.min.js') ?>"></script>
    <script src="<?= base_url('app/assets/js/waves.js') ?>"></script>

    <!-- App js -->
    <script src="<?= base_url('app/assets/js/theme.js') ?>"></script>
</body>

</html>