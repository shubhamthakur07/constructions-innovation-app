<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Constructions Innovation</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= asset_url('assets/admin/css/style.css') ?>" rel="stylesheet">
    <?php if (!empty($turnstileSiteKey)): ?>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php endif; ?>
</head>

<body class="auth-page">

    <div class="auth-card">
        <div class="auth-header">
            <h3><?= lang('App.admin_portal') ?></h3>
            <p><?= lang('App.welcome_back') ?></p>
        </div>
        <div class="auth-body">

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger mb-4 shadow-sm border-0">
                    <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= url_to('auth/attemptLogin') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-4">
                    <label for="email" class="form-label"><?= lang('App.email') ?></label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control border-start-0 ps-0" id="email" name="email"
                            value="<?= old('email') ?>" placeholder="name@example.com" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label"><?= lang('App.password') ?></label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control border-start-0 ps-0" id="password" name="password"
                            placeholder="<?= lang('App.password') ?>" required>
                    </div>
                </div>

                <?php if (!empty($turnstileSiteKey)): ?>
                <div class="mb-4">
                    <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey, 'attr') ?>" data-theme="light"></div>
                </div>
                <?php endif; ?>

                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-primary btn-lg shadow">
                        <?= lang('App.sign_in') ?> <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>

</html>