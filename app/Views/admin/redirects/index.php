<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.redirects_manager') ?></h4>
</div>

<?php if (session()->getFlashdata('message')): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= session()->getFlashdata('message') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<!-- Add New Redirect -->
<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="mb-0 fw-bold"><i class="fas fa-plus me-2 text-primary"></i><?= lang('App.redirects_add_new') ?></h6>
    </div>
    <div class="card-body p-4">
        <form action="<?= url_to('\App\Controllers\Admin\Redirects::store') ?>" method="post">
            <?= csrf_field() ?>

            <!-- Row 1: URL fields (full width each on mobile, side-by-side on desktop) -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.redirects_source') ?></label>
                    <div class="input-group">
                        <span class="input-group-text bg-danger bg-opacity-10 text-danger border-0"><i class="fas fa-sign-out-alt"></i></span>
                        <input type="text" name="source_url" class="form-control"
                            placeholder="<?= lang('App.redirects_source_help') ?>" required>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.redirects_target') ?></label>
                    <div class="input-group">
                        <span class="input-group-text bg-success bg-opacity-10 text-success border-0"><i class="fas fa-sign-in-alt"></i></span>
                        <input type="text" name="target_url" class="form-control"
                            placeholder="<?= lang('App.redirects_target_help') ?>" required>
                    </div>
                </div>
            </div>

            <!-- Row 2: Options + Submit (inline on desktop, stacked on mobile) -->
            <div class="row g-3 align-items-end">
                <div class="col-6 col-sm-4 col-lg-3">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.redirects_type') ?></label>
                    <select name="redirect_type" class="form-select">
                        <option value="301">301 — <?= lang('App.redirects_permanent') ?></option>
                        <option value="302">302 — <?= lang('App.redirects_temporary') ?></option>
                    </select>
                </div>
                <div class="col-6 col-sm-4 col-lg-3">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.status') ?></label>
                    <select name="is_active" class="form-select">
                        <option value="1"><?= lang('App.active') ?></option>
                        <option value="0"><?= lang('App.inactive') ?></option>
                    </select>
                </div>
                <div class="col-12 col-sm-4 col-lg-6">
                    <button type="submit" class="btn btn-primary w-100 w-sm-auto">
                        <i class="fas fa-plus me-1"></i><?= lang('App.redirects_save') ?>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Redirect List -->
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-white py-3 border-bottom">
        <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2 text-primary"></i><?= lang('App.redirects_list') ?> (<?= count($redirects) ?>)</h6>
    </div>

    <?php if (empty($redirects)): ?>
    <!-- Empty State -->
    <div class="card-body text-center py-5">
        <div class="mb-3">
            <i class="fas fa-exchange-alt fa-3x text-muted opacity-25"></i>
        </div>
        <p class="text-muted mb-0"><?= lang('App.redirects_empty') ?></p>
    </div>
    <?php else: ?>
    <!-- Desktop table (hidden on small screens) -->
    <div class="card-body p-0 d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="px-4" style="width: 50px">#</th>
                        <th><?= lang('App.redirects_source') ?></th>
                        <th><?= lang('App.redirects_target') ?></th>
                        <th style="width: 90px"><?= lang('App.redirects_type') ?></th>
                        <th style="width: 90px"><?= lang('App.status') ?></th>
                        <th class="text-end px-4" style="width: 130px"><?= lang('App.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($redirects as $r): ?>
                    <tr>
                        <td class="px-4 text-muted small"><?= $r['id'] ?></td>
                        <td>
                            <code class="text-danger small"><?= esc($r['source_url']) ?></code>
                        </td>
                        <td>
                            <code class="text-success small"><?= esc($r['target_url']) ?></code>
                        </td>
                        <td>
                            <?php if ((int)$r['redirect_type'] === 301): ?>
                            <span class="badge bg-primary">301</span>
                            <?php else: ?>
                            <span class="badge bg-warning text-dark">302</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($r['is_active']): ?>
                            <span class="badge bg-success"><?= lang('App.active') ?></span>
                            <?php else: ?>
                            <span class="badge bg-secondary"><?= lang('App.inactive') ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end px-4">
                            <div class="d-flex gap-1 justify-content-end flex-nowrap">
                                <a href="<?= url_to('\App\Controllers\Admin\Redirects::edit', $r['id']) ?>"
                                    class="btn btn-sm btn-outline-primary" title="<?= lang('App.edit') ?>">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= url_to('\App\Controllers\Admin\Redirects::delete', $r['id']) ?>"
                                    class="btn btn-sm btn-outline-danger ci-confirm-delete"
                                    data-message="<?= lang('App.redirects_confirm_delete') ?>" title="<?= lang('App.delete') ?>">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Mobile card list (shown only on small screens) -->
    <div class="card-body p-3 d-md-none">
        <div class="d-flex flex-column gap-3">
            <?php foreach ($redirects as $r): ?>
            <div class="border rounded-3 p-3">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <?php if ((int)$r['redirect_type'] === 301): ?>
                        <span class="badge bg-primary">301</span>
                        <?php else: ?>
                        <span class="badge bg-warning text-dark">302</span>
                        <?php endif; ?>
                        <?php if ($r['is_active']): ?>
                        <span class="badge bg-success"><?= lang('App.active') ?></span>
                        <?php else: ?>
                        <span class="badge bg-secondary"><?= lang('App.inactive') ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="<?= url_to('\App\Controllers\Admin\Redirects::edit', $r['id']) ?>"
                            class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <a href="<?= url_to('\App\Controllers\Admin\Redirects::delete', $r['id']) ?>"
                            class="btn btn-sm btn-outline-danger ci-confirm-delete"
                            data-message="<?= lang('App.redirects_confirm_delete') ?>">
                            <i class="fas fa-trash"></i>
                        </a>
                    </div>
                </div>
                <div class="mb-1">
                    <small class="text-muted text-uppercase fw-bold" style="font-size: .7rem"><?= lang('App.redirects_source') ?></small>
                    <div><code class="text-danger small"><?= esc($r['source_url']) ?></code></div>
                </div>
                <div>
                    <small class="text-muted text-uppercase fw-bold" style="font-size: .7rem"><?= lang('App.redirects_target') ?></small>
                    <div><code class="text-success small"><?= esc($r['target_url']) ?></code></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
