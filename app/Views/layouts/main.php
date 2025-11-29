<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Aplikasi Kepegawaian') ?> - PT. Media Nusa Kresindo</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <?= $this->renderSection('styles') ?>
    
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.5rem;
            margin: 0.25rem 0;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: rgba(255,255,255,0.1);
            border-radius: 0.5rem;
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <h4 class="text-white mb-4">
                        <i class="bi bi-building"></i> Kepegawaian
                    </h4>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link <?= uri_string() === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard') ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <?php if (hasRole(['admin', 'hr'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'master') !== false ? 'active' : '' ?>" href="#" data-bs-toggle="collapse" data-bs-target="#masterMenu">
                                <i class="bi bi-database"></i> Master Data
                            </a>
                            <div class="collapse <?= strpos(uri_string(), 'master') !== false ? 'show' : '' ?>" id="masterMenu">
                                <ul class="nav flex-column ms-3">
                                    <li><a class="nav-link" href="<?= base_url('master/departments') ?>">Departemen</a></li>
                                    <li><a class="nav-link" href="<?= base_url('master/positions') ?>">Jabatan</a></li>
                                    <li><a class="nav-link" href="<?= base_url('master/employees') ?>">Karyawan</a></li>
                                    <li><a class="nav-link" href="<?= base_url('master/users') ?>">Users</a></li>
                                </ul>
                            </div>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'attendance') !== false ? 'active' : '' ?>" href="<?= base_url('attendance') ?>">
                                <i class="bi bi-calendar-check"></i> Absensi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'leave') !== false ? 'active' : '' ?>" href="<?= base_url('leave') ?>">
                                <i class="bi bi-calendar-x"></i> Cuti
                            </a>
                        </li>
                        <?php if (hasRole(['admin', 'hr'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'payroll') !== false ? 'active' : '' ?>" href="<?= base_url('payroll') ?>">
                                <i class="bi bi-cash-coin"></i> Penggajian
                            </a>
                        </li>
                        <?php endif; ?>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'performance') !== false ? 'active' : '' ?>" href="<?= base_url('performance') ?>">
                                <i class="bi bi-graph-up"></i> Evaluasi Kinerja
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= strpos(uri_string(), 'reports') !== false ? 'active' : '' ?>" href="<?= base_url('reports') ?>">
                                <i class="bi bi-file-earmark-text"></i> Laporan
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>
            
            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 ms-sm-auto main-content">
                <!-- Top Navbar -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom mb-4">
                    <div class="container-fluid">
                        <div class="ms-auto d-flex align-items-center">
                            <span class="me-3"><?= session()->get('username') ?> (<?= ucfirst(session()->get('role')) ?>)</span>
                            <div class="dropdown">
                                <button class="btn btn-link dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-person-circle"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="<?= base_url('auth/profile') ?>">Profile</a></li>
                                    <li><a class="dropdown-item" href="<?= base_url('auth/change-password') ?>">Ganti Password</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?= base_url('auth/logout') ?>">Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </nav>
                
                <!-- Content -->
                <div class="container-fluid px-4">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>
    <?php else: ?>
        <?= $this->renderSection('content') ?>
    <?php endif; ?>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    
    <?= $this->renderSection('scripts') ?>
</body>
</html>

