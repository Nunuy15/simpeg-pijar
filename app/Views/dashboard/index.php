<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="mb-0">Dashboard</h2>
        <p class="text-muted">Selamat datang, <?= session()->get('username') ?>!</p>
    </div>
</div>

<?php if (in_array($role, ['admin', 'hr'])): ?>
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Karyawan</h6>
                        <h3 class="mb-0"><?= $total_employees ?? 0 ?></h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-people fs-4 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Absensi Hari Ini</h6>
                        <h3 class="mb-0"><?= $total_attendance_today ?? 0 ?></h3>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-calendar-check fs-4 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Cuti Pending</h6>
                        <h3 class="mb-0"><?= $pending_leaves ?? 0 ?></h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-calendar-x fs-4 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Penggajian Bulan Ini</h6>
                        <h3 class="mb-0"><?= $this_month_payroll ?? 0 ?></h3>
                    </div>
                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-cash-coin fs-4 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php elseif ($role === 'manager'): ?>
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Tim Absensi Hari Ini</h5>
                <h2><?= $team_attendance_today ?? 0 ?></h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Persetujuan Cuti Pending</h5>
                <h2><?= $pending_approvals ?? 0 ?></h2>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Status Absensi Hari Ini</h5>
                <?php if ($my_attendance_today): ?>
                    <p class="text-success">
                        <i class="bi bi-check-circle"></i> Sudah absen
                    </p>
                    <?php if ($my_attendance_today['check_in']): ?>
                        <p>Check-in: <?= date('H:i:s', strtotime($my_attendance_today['check_in'])) ?></p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-warning">
                        <i class="bi bi-clock"></i> Belum absen hari ini
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Riwayat Cuti Terbaru</h5>
                <?php if (!empty($my_leaves)): ?>
                    <ul class="list-unstyled">
                        <?php foreach ($my_leaves as $leave): ?>
                            <li>
                                <?= date('d/m/Y', strtotime($leave['start_date'])) ?> - 
                                <?= date('d/m/Y', strtotime($leave['end_date'])) ?>
                                <span class="badge bg-<?= $leave['status'] === 'approved' ? 'success' : ($leave['status'] === 'rejected' ? 'danger' : 'warning') ?>">
                                    <?= ucfirst($leave['status']) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">Tidak ada riwayat cuti</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

