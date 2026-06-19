<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row g-5 g-xl-8">
    <!-- Total Bikes -->
    <div class="col-xl-3">
        <div class="card bg-primary hoverable card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="bi bi-bicycle text-white fs-2x ms-n1"></i>
                <div class="text-white fw-bold fs-2 mb-2 mt-5"><?= $summary['total_bikes'] ?></div>
                <div class="fw-semibold text-white">Total Sepeda</div>
            </div>
        </div>
    </div>
    <!-- Total KM -->
    <div class="col-xl-3">
        <div class="card bg-info hoverable card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="bi bi-speedometer text-white fs-2x ms-n1"></i>
                <div class="text-white fw-bold fs-2 mb-2 mt-5"><?= $summary['total_km'] ?> KM</div>
                <div class="fw-semibold text-white">Jarak Tempuh</div>
            </div>
        </div>
    </div>
    <!-- Komponen Aman -->
    <div class="col-xl-3">
        <div class="card bg-success hoverable card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="bi bi-check-circle text-white fs-2x ms-n1"></i>
                <div class="text-white fw-bold fs-2 mb-2 mt-5"><?= $summary['status_aman'] ?></div>
                <div class="fw-semibold text-white">Komponen Aman</div>
            </div>
        </div>
    </div>
    <!-- Komponen Peringatan -->
    <div class="col-xl-3">
        <div class="card bg-danger hoverable card-xl-stretch mb-xl-8">
            <div class="card-body">
                <i class="bi bi-exclamation-triangle text-white fs-2x ms-n1"></i>
                <div class="text-white fw-bold fs-2 mb-2 mt-5"><?= $summary['status_kuning'] + $summary['status_merah'] ?></div>
                <div class="fw-semibold text-white">Perlu Perhatian</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-5 g-xl-8">
    <div class="col-xl-12">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-3 mb-1">Aktivitas Terbaru</span>
                </h3>
                <div class="card-toolbar">
                    <button class="btn btn-sm btn-light-primary">
                        <i class="bi bi-arrow-repeat"></i> Sync Strava
                    </button>
                </div>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table align-middle gs-0 gy-4">
                        <thead>
                            <tr class="fw-bold text-muted bg-light">
                                <th class="ps-4 min-w-125px rounded-start">Tanggal</th>
                                <th class="min-w-125px">Aktivitas</th>
                                <th class="min-w-125px">Jarak</th>
                                <th class="min-w-125px">Durasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($recent_activities)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">Belum ada aktivitas</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach($recent_activities as $act): ?>
                                <tr>
                                    <td class="ps-4"><?= date('d M Y', strtotime($act['date'])) ?></td>
                                    <td><?= esc($act['notes'] ?? 'Bersepeda') ?></td>
                                    <td><span class="badge badge-light-info fs-7 fw-bold"><?= $act['distance_km'] ?> KM</span></td>
                                    <td><?= isset($act['duration']) ? round($act['duration']/60) . ' Menit' : '-' ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
