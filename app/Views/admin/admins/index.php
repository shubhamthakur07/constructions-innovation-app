<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.manage_admins') ?></h4>
    <a href="<?= url_to('Admin\Admins::create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> <?= lang('App.register_new_admin') ?>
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
                        <th width="50">ID</th>
                        <th><?= lang('App.username') ?></th>
                        <th><?= lang('App.email') ?></th>
                        <th><?= lang('App.2fa_enabled') ?></th>
                        <th><?= lang('App.created_at') ?></th>
                        <th width="150"><?= lang('App.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($admins as $admin): ?>
                        <tr>
                            <td>
                                <?= $admin['id'] ?>
                            </td>
                            <td class="fw-bold">
                                <?= esc($admin['username']) ?>
                            </td>
                            <td>
                                <?= esc($admin['email']) ?>
                            </td>
                            <td>
                                <?php if ($admin['is_2fa_enabled']): ?>
                                    <span class="badge bg-success"><?= lang('App.yes') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= lang('App.no') ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= date('M d, Y', strtotime($admin['created_at'])) ?>
                            </td>
                            <td>
                                <a href="<?= url_to('Admin\Admins::edit', $admin['id']) ?>"
                                    class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($admin['id'] != session('auth_user_id')): ?>
                                    <a href="<?= url_to('Admin\Admins::delete', $admin['id']) ?>"
                                        class="btn btn-sm btn-outline-danger delete-item" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>