<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            <h3 class="fw-bold">Sepeda Saya</h3>
        </div>
        <div class="card-toolbar">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_bike">
                <i class="bi bi-plus fs-2"></i> Tambah Sepeda
            </button>
        </div>
    </div>
    <div class="card-body py-4">
        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5">
                <thead>
                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                        <th>Nama Sepeda</th>
                        <th>Brand / Model</th>
                        <th>Tipe</th>
                        <th>Total KM</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    <?php if(empty($bikes)): ?>
                    <tr><td colspan="5" class="text-center">Belum ada sepeda</td></tr>
                    <?php else: foreach($bikes as $b): ?>
                    <tr>
                        <td><?= esc($b['name']) ?></td>
                        <td><?= esc($b['brand']) ?> <?= esc($b['model']) ?></td>
                        <td><span class="badge badge-light-primary"><?= esc($b['type']) ?></span></td>
                        <td><?= esc($b['total_km']) ?> KM</td>
                        <td>
                            <a href="<?= base_url('bikes/show/'.$b['id']) ?>" class="btn btn-sm btn-light btn-active-light-primary">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Sepeda -->
<div class="modal fade" id="kt_modal_add_bike" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bold">Tambah Sepeda Baru</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                    <i class="bi bi-x fs-1"></i>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form action="<?= base_url('bikes/store') ?>" method="post" class="form">
                    <?= csrf_field() ?>
                    <div class="d-flex flex-column mb-7 fv-row">
                        <label class="d-flex align-items-center fs-6 fw-semibold form-label mb-2">
                            <span class="required">Nama/Julukan Sepeda</span>
                        </label>
                        <input type="text" class="form-control form-control-solid" placeholder="Misal: Si Hitam" name="name" required />
                    </div>
                    
                    <div class="row g-9 mb-7">
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-semibold mb-2">Merek (Brand)</label>
                            <input type="text" class="form-control form-control-solid" placeholder="Polygon / Specialized" name="brand" required />
                        </div>
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-semibold mb-2">Model</label>
                            <input type="text" class="form-control form-control-solid" placeholder="Strattos / Tarmac" name="model" required />
                        </div>
                    </div>

                    <div class="row g-9 mb-7">
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-semibold mb-2">Tipe Sepeda</label>
                            <select class="form-select form-select-solid" name="type" required>
                                <option value="Road Bike">Road Bike</option>
                                <option value="Gravel">Gravel</option>
                                <option value="MTB">MTB</option>
                                <option value="Fixie">Fixie</option>
                                <option value="City Bike">City Bike</option>
                            </select>
                        </div>
                        <div class="col-md-6 fv-row">
                            <label class="required fs-6 fw-semibold mb-2">Odometer Awal (KM)</label>
                            <input type="number" class="form-control form-control-solid" placeholder="0" name="total_km" value="0" min="0" required />
                            <div class="text-muted fs-7 mt-2">Isi jika sepeda sudah pernah dipakai sebelumnya.</div>
                        </div>
                    </div>
                    
                    <div class="text-center pt-15">
                        <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Sepeda</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
