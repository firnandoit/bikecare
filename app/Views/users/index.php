<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header border-0 pt-6">
        <div class="card-title">
            <h3 class="fw-bold">Manajemen Pengguna & Hak Akses</h3>
        </div>
    </div>
    
    <div class="card-body py-4">
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table align-middle table-row-dashed fs-6 gy-5">
                <thead>
                    <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role Saat Ini</th>
                        <th>Aksi / Ubah Role</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 fw-semibold">
                    <?php foreach($users as $user): ?>
                    <tr>
                        <td><?= esc($user['username']) ?></td>
                        <td><?= esc($user['email']) ?></td>
                        <td>
                            <?php if($user['role_id'] == 1): ?>
                                <span class="badge badge-light-primary"><?= esc($user['role_name']) ?></span>
                            <?php else: ?>
                                <span class="badge badge-light-secondary"><?= esc($user['role_name'] ?? 'User') ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <!-- Form Ubah Role -->
                            <?php if($user['id'] !== session()->get('id')): // Cegah ganti role diri sendiri ?>
                            <form action="<?= base_url('users/update-role') ?>" method="post" class="d-flex align-items-center">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <select name="role_id" class="form-select form-select-sm form-select-solid w-150px me-3">
                                    <?php foreach($roles as $role): ?>
                                        <option value="<?= $role['id'] ?>" <?= $role['id'] == $user['role_id'] ? 'selected' : '' ?>>
                                            <?= esc($role['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-light-primary">Simpan</button>
                            </form>
                            <?php else: ?>
                            <span class="text-muted">Tidak dapat mengubah role sendiri</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
