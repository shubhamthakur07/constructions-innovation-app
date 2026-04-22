<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">
                <?= esc($title) ?>
            </h5>
        </div>
    </div>
    <div class="card-body p-4">

        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('message') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li>
                            <?= esc($error) ?>
                        </li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= url_to('\App\Controllers\Admin\Admins::updateProfile') ?>" method="post"
            enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="mb-3">
                        <?php if ($user['profile_image']): ?>
                            <img src="<?= base_url($user['profile_image']) ?>" alt="Profile"
                                class="img-thumbnail rounded-circle mb-3"
                                style="width: 150px; height: 150px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                style="width: 150px; height: 150px;">
                                <i class="fas fa-user fa-4x text-muted"></i>
                            </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="profile_image"
                                class="form-label"><?= lang('App.change_profile_image') ?></label>
                            <input type="file" class="form-control" id="profile_image" name="profile_image"
                                accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="mb-3">
                        <label for="username" class="form-label"><?= lang('App.username') ?></label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="<?= esc($user['username']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label"><?= lang('App.email') ?></label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?= esc($user['email']) ?>" required>
                    </div>

                    <hr class="my-4">
                    <h6 class="fw-bold mb-3"><?= lang('App.change_password') ?> <small
                            class="text-muted fw-normal">(<?= lang('App.leave_blank_password') ?>)</small></h6>

                    <div class="mb-3">
                        <label for="password" class="form-label"><?= lang('App.new_password') ?></label>
                        <input type="password" class="form-control" id="password" name="password" minlength="6">
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label"><?= lang('App.confirm_new_password') ?></label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary px-4"><?= lang('App.update_profile') ?></button>
                    </div>
                </div>
            </div>
        </form>

        <hr class="my-5">

        <div class="row">
            <div class="col-md-12">
                <h5 class="fw-bold mb-3"><?= lang('App.security_2fa') ?></h5>

                <?php if ($user['is_2fa_enabled']): ?>
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>
                            <h6 class="mb-1 fw-bold"><?= lang('App.2fa_is_enabled') ?></h6>
                            <p class="mb-0 small">
                                <?= lang('App.2fa_secured_account') ?>
                                (<?= $user['two_fa_type'] == 'app' ? lang('App.method_app') : lang('App.method_email') ?>)
                            </p>
                        </div>
                        <a href="<?= url_to('\App\Controllers\Admin\Admins::disable2fa') ?>"
                            class="btn btn-outline-danger ms-auto confirm-action"
                            data-message="<?= lang('App.confirm_disable_2fa') ?>">
                            <?= lang('App.disable_2fa') ?>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="card bg-light border-0">
                        <div class="card-body">
                            <form action="<?= url_to('\App\Controllers\Admin\Admins::enable2fa') ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="secret" value="<?= $secret ?>">

                                <div class="row align-items-center mb-4">
                                    <div class="col-md-12">
                                        <h6 class="fw-bold"><?= lang('App.enhance_security') ?></h6>
                                        <div class="mb-3">
                                            <label class="form-label d-block"><?= lang('App.two_fa_method') ?></label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="two_fa_type"
                                                    id="type_app" value="app" checked>
                                                <label class="form-check-label"
                                                    for="type_app"><?= lang('App.method_app') ?></label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="two_fa_type"
                                                    id="type_email" value="email">
                                                <label class="form-check-label"
                                                    for="type_email"><?= lang('App.method_email') ?></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-5 text-center border-end" id="qr_section">
                                        <?php if (isset($qrCodeUrl)): ?>
                                            <div class="bg-white p-2 d-inline-block rounded shadow-sm mb-2">
                                                <img src="<?= $qrCodeUrl ?>" alt="QR Code" class="img-fluid"
                                                    style="width: 150px;">
                                            </div>
                                            <p class="text-muted small mb-0"><?= lang('App.secret_key') ?>:</p>
                                            <code class="user-select-all"><?= $secret ?></code>
                                        <?php else: ?>
                                            <div class="alert alert-warning">
                                                <?= lang('App.unable_to_generate_qr') ?>
                                            </div>
                                        <?php endif; ?>
                                        <p class="small text-muted mt-2"><?= lang('App.scan_qr_code') ?></p>
                                    </div>

                                    <div class="col-md-5 text-center border-end d-none" id="email_section">
                                        <div class="py-4">
                                            <i class="fas fa-envelope fa-4x text-muted mb-3"></i>
                                            <p><?= lang('App.otp_sent_to_email') ?></p>
                                            <button type="button" class="btn btn-outline-primary" id="btn_send_otp">
                                                Send Verification Code
                                            </button>
                                            <div id="otp_feedback" class="mt-2 small"></div>
                                        </div>
                                    </div>

                                    <div class="col-md-7">
                                        <div class="mb-3">
                                            <label for="code"
                                                class="form-label"><?= lang('App.verification_code') ?></label>
                                            <input type="text" class="form-control form-control-lg" id="code" name="code"
                                                placeholder="<?= lang('App.enter_6_digit_code') ?>" autocomplete="off"
                                                required>
                                        </div>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-shield-alt me-2"></i> <?= lang('App.verify_enable_2fa') ?>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function () {
        $('input[name="two_fa_type"]').change(function () {
            if ($(this).val() === 'email') {
                $('#qr_section').addClass('d-none');
                $('#email_section').removeClass('d-none');
            } else {
                $('#qr_section').removeClass('d-none');
                $('#email_section').addClass('d-none');
            }
        });

        $('#btn_send_otp').click(function () {
            var btn = $(this);
            btn.prop('disabled', true);

            $.get('<?= url_to("\App\Controllers\Admin\Admins::sendProfileOtp") ?>', function (response) {
                if (response.status === 'success') {
                    $('#otp_feedback').html('<span class="text-success">' + response.message + '</span>');
                } else {
                    $('#otp_feedback').html('<span class="text-danger">' + response.message + '</span>');
                    btn.prop('disabled', false);
                }
            }).fail(function () {
                $('#otp_feedback').html('<span class="text-danger">Network Error</span>');
                btn.prop('disabled', false);
            });
        });
    });
</script>
<?= $this->endSection() ?>