<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.newsletter_subscribers') ?></h4>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= url_to('App\Controllers\Admin\Newsletter::broadcast') ?>" class="btn btn-primary">
            <i class="fas fa-paper-plane me-2"></i><?= lang('App.send_broadcast') ?>
        </a>
        <a href="<?= url_to('App\Controllers\Admin\Newsletter::history') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-history me-2"></i><?= lang('App.broadcast_history') ?>
        </a>
    </div>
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

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white h-100 shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-bold"><?= lang('App.total_subscribers') ?></div>
                        <div class="h3 fw-bold mb-0">
                            <?= esc($total) ?>
                        </div>
                    </div>
                    <i class="fas fa-users fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white h-100 shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-white-50 small text-uppercase fw-bold">
                            <?= lang('App.verified_subscribers') ?></div>
                        <div class="h3 fw-bold mb-0">
                            <?= esc($verified) ?>
                        </div>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle" style="width:100%">
                <thead>
                    <tr>
                        <th><?= lang('App.email') ?></th>
                        <th><?= lang('App.status') ?></th>
                        <th><?= lang('App.joined_date') ?></th>
                        <th width="150"><?= lang('App.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($subscribers)): ?>
                        <?php foreach ($subscribers as $sub): ?>
                            <tr>
                                <td class="fw-bold">
                                    <?= esc($sub['email']) ?>
                                </td>
                                <td>
                                    <?php if ($sub['is_verified']): ?>
                                        <span class="badge bg-success"><?= lang('App.status_verified') ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark"><?= lang('App.status_pending') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($sub['created_at'])) ?>
                                </td>
                                <td>
                                    <a href="<?= url_to('App\Controllers\Admin\Newsletter::deleteSubscriber', $sub['id']) ?>"
                                        class="btn btn-sm btn-outline-danger delete-item">
                                        <i class="fas fa-trash"></i>
                                    </a>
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