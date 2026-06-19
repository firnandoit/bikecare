<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<!-- Bike Summary -->
<div class="card mb-5 mb-xl-10">
    <div class="card-body pt-9 pb-0">
        <div class="d-flex flex-wrap flex-sm-nowrap">
            <div class="me-7 mb-4">
                <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                    <div class="symbol-label bg-light">
                        <i class="bi bi-bicycle fs-5x text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center mb-2">
                            <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1"><?= $bike['name'] ?></a>
                        </div>
                        <div class="d-flex flex-wrap fw-bold fs-6 mb-4 pe-2">
                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                            <i class="bi bi-tag me-1"></i><?= $bike['brand'] ?> <?= $bike['model'] ?></a>
                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                            <i class="bi bi-gear me-1"></i><?= $bike['type'] ?></a>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap flex-stack">
                    <div class="d-flex flex-column flex-grow-1 pe-8">
                        <div class="d-flex flex-wrap">
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-speedometer2 fs-3 text-success me-2"></i>
                                    <div class="fs-2 fw-bolder"><?= $bike['total_km'] ?></div>
                                </div>
                                <div class="fw-bold fs-6 text-gray-400">Total KM</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-5 g-xl-8">
    <!-- Components -->
    <div class="col-xl-6">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-dark">Components</span>
                </h3>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-light-primary" data-bs-toggle="modal" data-bs-target="#addComponentModal">
                    <i class="bi bi-plus"></i> Add Component</button>
                </div>
            </div>
            <div class="card-body pt-5">
                <div class="table-responsive">
                    <table class="table align-middle gs-0 gy-4" id="kt_components_table">
                        <thead>
                            <tr class="fw-bolder text-muted bg-light">
                                <th class="ps-4 min-w-150px rounded-start">Component</th>
                                <th class="min-w-100px">Usage</th>
                                <th class="min-w-150px text-end rounded-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($components as $comp): ?>
                                <?php 
                                    $km_saat_ini = $bike['total_km'];
                                    $km_terpakai = $km_saat_ini - $comp['install_km'];
                                    $batas = $comp['replacement_interval_km'];
                                    $persen = ($batas > 0) ? ($km_terpakai / $batas) * 100 : 0;
                                    if($persen > 100) $persen = 100;
                                    
                                    $warna = 'success';
                                    if($persen > 70) $warna = 'warning';
                                    if($persen > 90) $warna = 'danger';
                                ?>
                                <tr>
                                    <td class="ps-4">
                                        <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bolder"><?= $comp['name'] ?></a>
                                        <span class="text-muted fw-bold d-block fs-7"><?= $comp['category'] ?> - <?= $comp['brand'] ?></span>
                                    </td>
                                    <td>
                                        <span class="text-dark fs-7 fw-bolder"><?= $km_terpakai ?> / <?= $batas ?> KM</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex flex-column w-100 mt-3">
                                            <div class="d-flex justify-content-end align-items-center mb-2">
                                                <span class="text-muted fs-7 fw-bold"><?= round($persen) ?>%</span>
                                            </div>
                                            <div class="h-5px w-100 bg-light mb-3">
                                                <div class="bg-<?= $warna ?> rounded h-5px" role="progressbar" style="width: <?= $persen ?>%;"></div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Activities -->
    <div class="col-xl-6">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder text-dark">Recent Activities</span>
                </h3>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-light-success" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                    <i class="bi bi-plus"></i> Add Ride</button>
                </div>
            </div>
            <div class="card-body pt-5">
                <div class="timeline-label">
                    <?php foreach($activities as $act): ?>
                        <div class="timeline-item">
                            <div class="timeline-label fw-bolder text-gray-800 fs-6"><?= date('d M', strtotime($act['date'])) ?></div>
                            <div class="timeline-badge">
                                <i class="fa fa-genderless text-success fs-1"></i>
                            </div>
                            <div class="fw-mormal timeline-content text-muted ps-3">
                                Gowes sejauh <span class="fw-bolder text-gray-800"><?= $act['distance_km'] ?> KM</span> selama <?= $act['duration'] ?> menit. 
                                <br/><small><?= $act['notes'] ?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <?php if(empty($activities)): ?>
                        <p class="text-muted">No activities yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Component -->
<div class="modal fade" id="addComponentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bolder">Add Component</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1"><i class="bi bi-x fs-1"></i></span>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form class="form" action="<?= base_url('components/store') ?>" method="post">
                    <input type="hidden" name="bike_id" value="<?= $bike['id'] ?>" />
                    <div class="d-flex flex-column scroll-y me-n7 pe-7">
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Component Name</label>
                            <input type="text" class="form-control form-control-solid" name="name" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Category</label>
                            <select name="category" class="form-select form-select-solid fw-bold">
                                <option value="Rantai">Rantai</option>
                                <option value="Cassette / Freewheel">Cassette / Freewheel</option>
                                <option value="Chainring">Chainring</option>
                                <option value="Ban Depan">Ban Depan</option>
                                <option value="Ban Belakang">Ban Belakang</option>
                                <option value="Kampas Rem">Kampas Rem</option>
                                <option value="Bearing">Bearing</option>
                                <option value="Bottom Bracket">Bottom Bracket</option>
                                <option value="Pedal">Pedal</option>
                                <option value="Custom">Custom</option>
                            </select>
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Brand</label>
                            <input type="text" class="form-control form-control-solid" name="brand" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Install Date</label>
                            <input type="date" class="form-control form-control-solid" name="install_date" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">KM at Install</label>
                            <input type="number" class="form-control form-control-solid" name="install_km" value="<?= $bike['total_km'] ?>" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Replacement Interval (KM)</label>
                            <input type="number" class="form-control form-control-solid" name="replacement_interval_km" placeholder="e.g. 3000" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Notes</label>
                            <textarea class="form-control form-control-solid" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="text-center pt-15">
                        <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Discard</button>
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Add Activity -->
<div class="modal fade" id="addActivityModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="fw-bolder">Add Ride Activity</h2>
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal">
                    <span class="svg-icon svg-icon-1"><i class="bi bi-x fs-1"></i></span>
                </div>
            </div>
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <form class="form" action="<?= base_url('activities/store') ?>" method="post">
                    <input type="hidden" name="bike_id" value="<?= $bike['id'] ?>" />
                    <div class="d-flex flex-column scroll-y me-n7 pe-7">
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Date</label>
                            <input type="date" class="form-control form-control-solid" name="date" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="required fs-6 fw-bold mb-2">Distance (KM)</label>
                            <input type="number" class="form-control form-control-solid" name="distance_km" placeholder="e.g. 50" required />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Duration (Minutes)</label>
                            <input type="number" class="form-control form-control-solid" name="duration" placeholder="e.g. 120" />
                        </div>
                        <div class="fv-row mb-7">
                            <label class="fs-6 fw-bold mb-2">Notes</label>
                            <textarea class="form-control form-control-solid" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="text-center pt-15">
                        <button type="reset" class="btn btn-light me-3" data-bs-dismiss="modal">Discard</button>
                        <button type="submit" class="btn btn-primary">Save Ride</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof jQuery !== 'undefined') {
        $('#kt_components_table').DataTable({
            "info": false,
            'order': [],
            "pageLength": 5,
            "lengthChange": false
        });
    }
});
</script>
<?= $this->endSection() ?>
