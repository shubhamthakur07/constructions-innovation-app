<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.blog_posts') ?></h4>
    <a href="<?= url_to('Admin\Posts::create') ?>" class="btn btn-primary">
        <i class="fas fa-plus"></i> <?= lang('App.create_new_post') ?>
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
                        <th width="100"><?= lang('App.image') ?></th>
                        <th><?= lang('App.title') ?></th>
                        <th><?= lang('App.status') ?></th>
                        <th><?= lang('App.views') ?></th>
                        <th><?= lang('App.created_at') ?></th>
                        <th width="150"><?= lang('App.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as $post): ?>
                        <tr>
                            <td>
                                <?= $post['id'] ?>
                            </td>
                            <td>
                                <?php if ($post['image']): ?>
                                    <img src="<?= base_url($post['image']) ?>" alt="<?= lang('App.thumbnail') ?>"
                                        class="rounded" width="60" height="40" style="object-fit: cover;">
                                <?php else: ?>
                                    <span class="text-muted"><i class="fas fa-image fa-2x"></i></span>
                                <?php endif; ?>
                            </td>
                            <td class="fw-bold">
                                <?= esc($post['title']) ?>
                            </td>
                            <td>
                                <?php if ($post['status'] == 'published'): ?>
                                    <span class="badge bg-success"><?= lang('App.published') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= lang('App.draft') ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?= $post['views'] ?>
                            </td>
                            <td>
                                <?= date('M d, Y', strtotime($post['created_at'])) ?>
                            </td>
                            <td>
                                <a href="<?= url_to('Admin\Posts::edit', $post['id']) ?>"
                                    class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= url_to('Admin\Posts::delete', $post['id']) ?>"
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