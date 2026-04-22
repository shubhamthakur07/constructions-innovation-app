<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.custom_pages') ?></h4>
    <a href="<?= url_to('Admin\Pages::create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> <?= lang('App.create_new_page') ?>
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
                        <th><?= lang('App.title') ?></th>
                        <th><?= lang('App.slug') ?></th>
                        <th><?= lang('App.status') ?></th>
                        <th><?= lang('App.created_at') ?></th>
                        <th width="150"><?= lang('App.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pages as $page): ?>
                        <tr>
                            <td>
                                <?= $page['id'] ?>
                            </td>
                            <td class="fw-bold">
                                <?= esc($page['title']) ?>
                            </td>
                            <td><code><?= esc($page['slug']) ?></code></td>
                            <td>
                                <?php if ($page['status'] == 'published'): ?>
                                    <span class="badge bg-success"><?= lang('App.published') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= lang('App.draft') ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= date('M d, Y', strtotime($page['created_at'])) ?>
                            </td>
                            <td>
                                <a href="<?= url_to('Admin\Pages::edit', $page['id']) ?>"
                                    class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= url_to('Admin\Pages::delete', $page['id']) ?>"
                                    class="btn btn-sm btn-outline-danger delete-item" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>