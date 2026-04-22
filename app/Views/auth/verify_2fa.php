<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify 2FA - Admin Panel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= asset_url('assets/admin/css/style.css') ?>" rel="stylesheet">
</head>

<body class="auth-page">

    <div class="auth-card">
        <div class="auth-header">
            <h3 class="fw-bold mb-0"><?= lang('App.security_2fa') ?></h3>
            <p class="mb-0 opacity-75 small">
                <?= isset($two_fa_type) && $two_fa_type == 'email'
                    ? lang('App.enter_email_code')
                    : lang('App.enter_app_code') ?>
            </p>
        </div>
        <div class="auth-body">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger text-center mb-4 border-0 shadow-sm">
                    <i class="fas fa-times-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= url_to('Auth::process2fa') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-4">
                    <label for="code" class="form-label"><?= lang('App.verification_code') ?></label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="fas fa-shield-alt"></i></span>
                        <input type="text" class="form-control border-start-0 ps-0 text-center" id="code" name="code"
                            placeholder="000 000" required autofocus autocomplete="off"
                            style="letter-spacing: 5px; font-weight: 700; font-size: 1.2rem;">
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary shadow">
                        <?= lang('App.verify_code') ?> <i class="fas fa-check ms-2"></i>
                    </button>
                    <a href="<?= url_to('auth/logout') ?>" class="btn btn-light text-muted btn-sm mt-2">
                        <?= lang('App.cancel_logout') ?>
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>