<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            <h3 class="fw-bold">Riwayat Aktivitas</h3>
        </div>
    </div>
    <div class="card-body py-4">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5">
                <thead>
                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                        <th>Tanggal</th>
                        <th>Sepeda</th>
                        <th>Jarak (KM)</th>
                        <th>Durasi (Menit)</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    <?php if(empty($activities)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada aktivitas bersepeda</td></tr>
                    <?php else: foreach($activities as $a): ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($a['date'])) ?></td>
                        <td><?= esc($a['bike_name']) ?></td>
                        <td><span class="fw-bold text-info"><?= $a['distance_km'] ?> KM</span></td>
                        <td><?= isset($a['duration']) ? round($a['duration'] / 60) : '-' ?></td>
                        <td><?= esc($a['notes']) ?></td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
