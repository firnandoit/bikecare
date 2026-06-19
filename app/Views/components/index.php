<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            <h3 class="fw-bold">Komponen Terpasang</h3>
        </div>
    </div>
    <div class="card-body py-4">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5">
                <thead>
                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                        <th>Komponen</th>
                        <th>Sepeda</th>
                        <th>Pemasangan</th>
                        <th>Pemakaian</th>
                        <th>Sisa Umur</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    <?php if(empty($components)): ?>
                    <tr><td colspan="6" class="text-center">Belum ada komponen terpasang</td></tr>
                    <?php else: foreach($components as $c): ?>
                    <tr>
                        <td>
                            <span class="fw-bold d-block"><?= esc($c['name']) ?></span>
                            <span class="text-muted fs-7"><?= esc($c['category']) ?> - <?= esc($c['brand']) ?></span>
                        </td>
                        <td><?= esc($c['bike_name']) ?></td>
                        <td><?= date('d M Y', strtotime($c['install_date'])) ?></td>
                        <td><?= $c['health']['pemakaian_km'] ?> KM</td>
                        <td><?= $c['health']['sisa_km'] ?> KM</td>
                        <td>
                            <?php 
                            if($c['health']['status'] == 'Hijau') echo '<span class="badge badge-light-success">Aman ('.$c['health']['persentase'].'%)</span>';
                            elseif($c['health']['status'] == 'Kuning') echo '<span class="badge badge-light-warning">Perhatian ('.$c['health']['persentase'].'%)</span>';
                            else echo '<span class="badge badge-light-danger">Ganti!</span>';
                            ?>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
