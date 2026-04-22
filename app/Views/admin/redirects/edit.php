<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.redirects_edit') ?></h4>
    <a href="<?= url_to('\App\Controllers\Admin\Redirects::index') ?>" class="btn btn-sm btn-outline-secondary">
        <i class="fas fa-arrow-left me-1"></i><?= lang('App.back_to_list') ?>
    </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= session()->getFlashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<div class="card shadow-sm border-0 rounded-3">
    <div class="card-body p-4">
        <form action="<?= url_to('\App\Controllers\Admin\Redirects::update', $redirect['id']) ?>" method="post">
            <?= csrf_field() ?>

            <!-- Row 1: URL fields -->
            <div class="row g-3 mb-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.redirects_source') ?></label>
                    <div class="input-group">
                        <span class="input-group-text bg-danger bg-opacity-10 text-danger border-0"><i class="fas fa-sign-out-alt"></i></span>
                        <input type="text" name="source_url" class="form-control"
                            value="<?= esc($redirect['source_url']) ?>" required>
                    </div>
                    <small class="text-muted"><?= lang('App.redirects_source_help') ?></small>
                </div>
                <div class="col-12 col-lg-6">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.redirects_target') ?></label>
                    <div class="input-group">
                        <span class="input-group-text bg-success bg-opacity-10 text-success border-0"><i class="fas fa-sign-in-alt"></i></span>
                        <input type="text" name="target_url" class="form-control"
                            value="<?= esc($redirect['target_url']) ?>" required>
                    </div>
                    <small class="text-muted"><?= lang('App.redirects_target_help') ?></small>
                </div>
            </div>

            <!-- Row 2: Options -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-sm-4 col-lg-3">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.redirects_type') ?></label>
                    <select name="redirect_type" class="form-select">
                        <option value="301" <?= (int)$redirect['redirect_type'] === 301 ? 'selected' : '' ?>>301 — <?= lang('App.redirects_permanent') ?></option>
                        <option value="302" <?= (int)$redirect['redirect_type'] === 302 ? 'selected' : '' ?>>302 — <?= lang('App.redirects_temporary') ?></option>
                    </select>
                </div>
                <div class="col-6 col-sm-4 col-lg-3">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.status') ?></label>
                    <select name="is_active" class="form-select">
                        <option value="1" <?= $redirect['is_active'] ? 'selected' : '' ?>><?= lang('App.active') ?></option>
                        <option value="0" <?= !$redirect['is_active'] ? 'selected' : '' ?>><?= lang('App.inactive') ?></option>
                    </select>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i><?= lang('App.save_changes') ?>
                </button>
                <a href="<?= url_to('\App\Controllers\Admin\Redirects::index') ?>"
                    class="btn btn-outline-secondary"><?= lang('App.cancel') ?></a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
