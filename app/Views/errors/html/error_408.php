<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="ci-error-page">
    <div class="container">
        <div class="ci-error-content text-center">
            <div class="ci-error-icon ci-error-icon--warning">
                <i class="fas fa-clock"></i>
            </div>
            <h1 class="ci-error-code">408</h1>
            <h2 class="ci-error-title"><?= lang('App.error_408_title') ?></h2>
            <p class="ci-error-message"><?= lang('App.error_408_message') ?></p>
            <div class="ci-error-actions">
                <a href="<?= base_url() ?>" class="btn ci-btn-primary">
                    <i class="fas fa-home me-2"></i><?= lang('App.back_to_home') ?>
                </a>
                <a href="javascript:location.reload()" class="btn ci-btn-outline">
                    <i class="fas fa-redo me-2"></i><?= lang('App.try_again') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
