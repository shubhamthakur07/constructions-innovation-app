<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.broadcast_newsletter') ?></h4>
    <a href="<?= url_to('App\Controllers\Admin\Newsletter::index') ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i><?= lang('App.back_to_list') ?>
    </a>
</div>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body">
            <form action="<?= url_to('App\Controllers\Admin\Newsletter::sendBroadcast') ?>" method="post">
                <?= csrf_field() ?>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.subject_line') ?></label>
                    <input type="text" class="form-control form-control-lg" name="subject"
                        placeholder="<?= lang('App.enter_subject') ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.email_body') ?></label>
                    <textarea class="form-control ckeditor" name="body" rows="12" placeholder="<?= lang('App.enter_body') ?>"
                        required></textarea>
                    <div class="form-text mt-2"><i class="fas fa-info-circle me-1"></i> <?= lang('App.html_allowed_tracking') ?></div>
                </div>

                <div class="alert alert-info border-0 bg-info-subtle text-info-emphasis">
                    <i class="fas fa-info-circle me-2"></i>
                    <?= lang('App.broadcast_info') ?>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4">
                    <button type="button" class="btn btn-light" onclick="history.back()"><?= lang('App.cancel') ?></button>
                    <button type="button" class="btn btn-primary px-4" id="sendBroadcastBtn">
                        <i class="fas fa-paper-plane me-2"></i><?= lang('App.send_broadcast') ?>
                    </button>
                </div>
            </form>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    $('#sendBroadcastBtn').on('click', function() {
        var form = $(this).closest('form');
        Swal.fire({
            title: window.translations.areYouSure,
            text: '<?= lang('App.confirm_broadcast') ?>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: window.translations.yesProceed,
            cancelButtonText: window.translations.cancel
        }).then(function(result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>