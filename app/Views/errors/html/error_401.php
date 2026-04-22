<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="ci-error-page">
    <div class="container">
        <div class="ci-error-content text-center">
            <div class="ci-error-icon ci-error-icon--lock">
                <i class="fas fa-lock"></i>
            </div>
            <h1 class="ci-error-code">401</h1>
            <h2 class="ci-error-title"><?= lang('App.error_401_title') ?></h2>
            <p class="ci-error-message"><?= lang('App.error_401_message') ?></p>
            <div class="ci-error-actions">
                <a href="<?= base_url() ?>" class="btn ci-btn-primary">
                    <i class="fas fa-home me-2"></i><?= lang('App.back_to_home') ?>
                </a>
                <a href="<?= base_url('auth/login') ?>" class="btn ci-btn-outline">
                    <i class="fas fa-sign-in-alt me-2"></i><?= lang('App.login') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
