<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - BikeCare</title>
    <link href="<?= base_url('assets/plugins/global/plugins.bundle.css') ?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/style.bundle.css') ?>" rel="stylesheet" type="text/css" />
</head>
<body id="kt_body" class="header-fixed header-tablet-and-mobile-fixed toolbar-enabled toolbar-fixed aside-enabled aside-fixed" style="--kt-toolbar-height:55px;--kt-toolbar-height-tablet-and-mobile:55px">
    <div class="d-flex flex-column flex-root">
        <div class="page d-flex flex-row flex-column-fluid">
            <!-- Sidebar -->
            <div id="kt_aside" class="aside aside-dark aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
                <div class="aside-logo flex-column-auto" id="kt_aside_logo">
                    <a href="<?= base_url('dashboard') ?>">
                        <h2 class="text-white mt-3">BikeCare</h2>
                    </a>
                </div>
                <div class="aside-menu flex-column-fluid">
                    <div class="hover-scroll-overlay-y my-5 my-lg-5" id="kt_aside_menu_wrapper" data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu" data-kt-scroll-offset="0">
                        <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500" id="#kt_aside_menu" data-kt-menu="true" data-kt-menu-expand="false">
                            <div class="menu-item">
                                <a class="menu-link <?= (url_is('dashboard') || url_is('/')) ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                                    <span class="menu-icon"><i class="bi bi-grid fs-3"></i></span>
                                    <span class="menu-title">Dashboard</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link <?= url_is('bikes*') ? 'active' : '' ?>" href="<?= base_url('bikes') ?>">
                                    <span class="menu-icon"><i class="bi bi-bicycle fs-3"></i></span>
                                    <span class="menu-title">Sepeda Saya</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link <?= url_is('components*') ? 'active' : '' ?>" href="<?= base_url('components') ?>">
                                    <span class="menu-icon"><i class="bi bi-gear fs-3"></i></span>
                                    <span class="menu-title">Komponen</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link <?= url_is('activities*') ? 'active' : '' ?>" href="<?= base_url('activities') ?>">
                                    <span class="menu-icon"><i class="bi bi-activity fs-3"></i></span>
                                    <span class="menu-title">Aktivitas</span>
                                </a>
                            </div>
                            <?php if(session()->get('role_id') == 1): ?>
                            <div class="menu-item pt-5">
                                <div class="menu-content"><span class="menu-heading fw-bold text-uppercase fs-7">Admin</span></div>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link <?= url_is('settings*') ? 'active' : '' ?>" href="<?= base_url('settings') ?>">
                                    <span class="menu-icon"><i class="bi bi-sliders fs-3"></i></span>
                                    <span class="menu-title">Pengaturan</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link <?= url_is('users*') ? 'active' : '' ?>" href="<?= base_url('users') ?>">
                                    <span class="menu-icon"><i class="bi bi-people fs-3"></i></span>
                                    <span class="menu-title">Manajemen User</span>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Wrapper -->
            <div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
                <!-- Header -->
                <div id="kt_header" class="header align-items-stretch">
                    <div class="container-fluid d-flex align-items-stretch justify-content-between">
                        <div class="d-flex align-items-center d-lg-none ms-n2 me-2" title="Show aside menu">
                            <div class="btn btn-icon btn-active-light-primary w-30px h-30px w-md-40px h-md-40px" id="kt_aside_mobile_toggle">
                                <i class="bi bi-list fs-1"></i>
                            </div>
                        </div>
                        <div class="d-flex align-items-stretch justify-content-between flex-lg-grow-1">
                            <div class="d-flex align-items-stretch" id="kt_header_nav"></div>
                            <div class="d-flex align-items-stretch flex-shrink-0">
                                <div class="d-flex align-items-center ms-1 ms-lg-3">
                                    <div class="btn btn-icon btn-icon-muted btn-active-light btn-active-color-primary w-30px h-30px w-md-40px h-md-40px" id="kt_quick_user_toggle">
                                        <i class="bi bi-person fs-1"></i> <?= session()->get('username') ?>
                                    </div>
                                    <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-light-danger ms-3">Logout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content -->
                <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
                    <div class="post d-flex flex-column-fluid" id="kt_post">
                        <div id="kt_content_container" class="container-xxl">
                            <?= $this->renderSection('content') ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?= base_url('assets/plugins/global/plugins.bundle.js') ?>"></script>
    <script src="<?= base_url('assets/js/scripts.bundle.js') ?>"></script>
</body>
</html>
