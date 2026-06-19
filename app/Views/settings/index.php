<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card mb-5 mb-xl-10">
    <div class="card-header border-0 cursor-pointer">
        <div class="card-title m-0">
            <h3 class="fw-bold m-0">Pengaturan Aplikasi</h3>
        </div>
    </div>
    
    <div id="kt_account_settings_profile_details" class="collapse show">
        <form action="<?= base_url('settings/update') ?>" method="post" class="form">
            <?= csrf_field() ?>
            <div class="card-body border-top p-9">
                
                <?php if(session()->getFlashdata('message')): ?>
                    <div class="alert alert-success"><?= session()->getFlashdata('message') ?></div>
                <?php endif; ?>

                <?php foreach($settings as $setting): ?>
                <div class="row mb-6">
                    <label class="col-lg-4 col-form-label required fw-semibold fs-6 text-capitalize">
                        <?= str_replace('_', ' ', $setting['key']) ?>
                    </label>
                    <div class="col-lg-8 fv-row">
                        <?php if($setting['key'] == 'maintenance_mode'): ?>
                            <select name="<?= $setting['key'] ?>" class="form-select form-select-solid form-select-lg">
                                <option value="false" <?= $setting['value'] == 'false' ? 'selected' : '' ?>>Nonaktif</option>
                                <option value="true" <?= $setting['value'] == 'true' ? 'selected' : '' ?>>Aktif</option>
                            </select>
                        <?php else: ?>
                            <input type="text" name="<?= $setting['key'] ?>" class="form-control form-control-lg form-control-solid" value="<?= esc($setting['value']) ?>" />
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="card-footer d-flex justify-content-end py-6 px-9">
                <button type="reset" class="btn btn-light btn-active-light-primary me-2">Batal</button>
                <button type="submit" class="btn btn-primary" id="kt_account_profile_details_submit">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
