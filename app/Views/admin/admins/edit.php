<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <?= esc($title) ?>
                    </h5>
                    <a href="<?= url_to('Admin\Admins::index') ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> <?= lang('App.back_to_list') ?>
                    </a>
                </div>
            </div>
            <div class="card-body p-4">

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li>
                                    <?= esc($error) ?>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= url_to('Admin\Admins::update', $admin['id']) ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="username" class="form-label"><?= lang('App.username') ?> <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="<?= old('username', $admin['username']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label"><?= lang('App.email') ?> <span
                                class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?= old('email', $admin['email']) ?>" required>
                    </div>

                    <div class="alert alert-warning">
                        <small><?= lang('App.leave_password_empty') ?></small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label"><?= lang('App.new_password') ?></label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password"
                                class="form-label"><?= lang('App.confirm_new_password') ?></label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="is_2fa_enabled" name="is_2fa_enabled"
                            value="1" <?= old('is_2fa_enabled', $admin['is_2fa_enabled']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_2fa_enabled"><?= lang('App.enable_2fa_label') ?></label>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i> <?= lang('App.update_admin') ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>