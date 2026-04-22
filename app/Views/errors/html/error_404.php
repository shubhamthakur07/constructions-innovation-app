<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="ci-error-page">
    <div class="container">
        <div class="ci-error-content text-center">
            <div class="ci-error-icon">
                <i class="fas fa-search"></i>
            </div>
            <h1 class="ci-error-code">404</h1>
            <h2 class="ci-error-title"><?= lang('App.error_404_title') ?></h2>
            <p class="ci-error-message"><?= lang('App.error_404_message') ?></p>
            <div class="ci-error-actions">
                <a href="<?= base_url() ?>" class="btn ci-btn-primary">
                    <i class="fas fa-home me-2"></i><?= lang('App.back_to_home') ?>
                </a>
                <a href="<?= base_url('contact') ?>" class="btn ci-btn-outline">
                    <i class="fas fa-envelope me-2"></i><?= lang('App.contact') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
