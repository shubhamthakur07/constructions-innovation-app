<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.broadcast_history') ?></h4>
    <a href="<?= url_to('App\Controllers\Admin\Newsletter::index') ?>" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i><?= lang('App.back_to_dashboard') ?>
    </a>
</div>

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

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle" style="width:100%">
                <thead>
                    <tr>
                        <th><?= lang('App.subject') ?></th>
                        <th><?= lang('App.sent_date') ?></th>
                        <th><?= lang('App.unique_opens') ?></th>
                        <th><?= lang('App.details') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($broadcasts)): ?>
                        <?php foreach ($broadcasts as $broadcast): ?>
                            <tr>
                                <td class="fw-bold">
                                    <?= esc($broadcast['subject']) ?>
                                </td>
                                <td>
                                    <?= date('M d, Y H:i', strtotime($broadcast['sent_at'])) ?>
                                </td>
                                <td>
                                    <span class="badge bg-primary">
                                        <?= esc($broadcast['opens']) ?> <?= lang('App.opens') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted small">N/A</span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>