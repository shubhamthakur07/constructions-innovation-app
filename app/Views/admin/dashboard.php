<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Stat Card 1 -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase mb-2 small"><?= lang('App.total_users') ?></h6>
                    <h3 class="fw-bold mb-0 text-dark">
                        <?= $users_count ?>
                    </h3>
                </div>
                <div class="icon-box bg-light rounded-circle p-3 text-primary d-none d-sm-flex">
                    <i class="fas fa-users fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <span class="badge bg-success bg-opacity-10 text-success"><i class="fas fa-arrow-up"></i>
                    <?= lang('App.active') ?></span>
                <small class="text-muted ms-1 d-none d-sm-inline"><?= lang('App.registered_admins') ?></small>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3" style="border-left-color: #007bff;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase mb-2 small"><?= lang('App.blog_posts') ?></h6>
                    <h3 class="fw-bold mb-0 text-dark">
                        <?= $posts_count ?>
                    </h3>
                </div>
                <div class="icon-box bg-light rounded-circle p-3 text-primary d-none d-sm-flex"
                    style="color: #007bff !important;">
                    <i class="fas fa-newspaper fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <small class="text-muted"><?= lang('App.total_articles') ?></small>
            </div>
        </div>
    </div>

    <!-- Stat Card 3 -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3" style="border-left-color: #28a745;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase mb-2 small"><?= lang('App.projects') ?></h6>
                    <h3 class="fw-bold mb-0 text-dark">
                        <?= $projects_count ?>
                    </h3>
                </div>
                <div class="icon-box bg-light rounded-circle p-3 text-primary d-none d-sm-flex"
                    style="color: #28a745 !important;">
                    <i class="fas fa-project-diagram fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <small class="text-muted"><?= lang('App.showcase_items') ?></small>
            </div>
        </div>
    </div>

    <!-- Stat Card 4 -->
    <div class="col-6 col-lg-3">
        <div class="card stat-card p-3" style="border-left-color: #ffc107;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase mb-2 small"><?= lang('App.pages') ?></h6>
                    <h3 class="fw-bold mb-0 text-dark">
                        <?= $pages_count ?>
                    </h3>
                </div>
                <div class="icon-box bg-light rounded-circle p-3 text-primary d-none d-sm-flex"
                    style="color: #ffc107 !important;">
                    <i class="fas fa-file-alt fa-lg"></i>
                </div>
            </div>
            <div class="mt-3">
                <small class="text-muted"><?= lang('App.static_pages') ?></small>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Main Column -->
    <div class="col-lg-8">
        <!-- Top Projects -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><?= lang('App.top_viewed_projects') ?></h6>
                <a href="<?= url_to('\App\Controllers\Admin\Projects::index') ?>"
                    class="btn btn-sm btn-light"><?= lang('App.view_all') ?></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4"><?= lang('App.project') ?></th>
                                <th><?= lang('App.views') ?></th>
                                <th><?= lang('App.status') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($top_projects)): ?>
                            <?php foreach ($top_projects as $project): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <?php if ($project['image']): ?>
                                        <img src="<?= base_url($project['image']) ?>" class="rounded me-2" width="40"
                                            height="40" style="object-fit: cover;">
                                        <?php else: ?>
                                        <div class="rounded me-2 bg-light d-flex align-items-center justify-content-center"
                                            style="width: 40px; height: 40px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                        <?php endif; ?>
                                        <span class="fw-medium"><?= esc($project['title']) ?></span>
                                    </div>
                                </td>
                                <td><?= $project['views'] ?></td>
                                <td>
                                    <?php if ($project['status'] == 'published'): ?>
                                    <span
                                        class="badge bg-success bg-opacity-10 text-success"><?= lang('App.published') ?></span>
                                    <?php else: ?>
                                    <span
                                        class="badge bg-secondary bg-opacity-10 text-secondary"><?= lang('App.draft') ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-3"><?= lang('App.no_projects_found') ?></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Contact Messages -->
        <div class="card">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold"><?= lang('App.recent_messages') ?></h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4"><?= lang('App.name') ?></th>
                                <th><?= lang('App.subject') ?></th>
                                <th><?= lang('App.date') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_messages)): ?>
                            <?php foreach ($recent_messages as $msg): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-medium"><?= esc($msg['name']) ?></div>
                                    <small class="text-muted"><?= esc($msg['email']) ?></small>
                                </td>
                                <td><?= esc($msg['subject']) ?></td>
                                <td><?= date('M d, Y', strtotime($msg['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center py-3"><?= lang('App.no_messages_found') ?></td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Side Column -->
    <div class="col-lg-4">
        <!-- Top Posts -->
        <div class="card mb-4">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><?= lang('App.top_blog_posts') ?></h6>
                <a href="<?= url_to('\App\Controllers\Admin\Posts::index') ?>"
                    class="btn btn-sm btn-light"><?= lang('App.view_all') ?></a>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php if (!empty($top_posts)): ?>
                    <?php foreach ($top_posts as $post): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                        <div class="d-flex align-items-center" style="max-width: 80%;">
                            <span class="text-truncate fw-medium"><?= esc($post['title']) ?></span>
                        </div>
                        <span class="badge bg-primary rounded-pill"><?= $post['views'] ?></span>
                    </li>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <li class="list-group-item text-center py-3"><?= lang('App.no_posts_found') ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <!-- Activity Log -->
        <div class="card">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold"><?= lang('App.recent_activity') ?></h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php if (!empty($activity_logs)): ?>
                    <?php foreach ($activity_logs as $log): ?>
                    <div class="pb-3 border-start ps-3 ms-2 position-relative">
                        <div class="position-absolute bg-light border rounded-circle"
                            style="width: 12px; height: 12px; left: -6px; top: 5px;"></div>
                        <p class="mb-1 text-dark fw-medium"><?= esc($log['action']) ?></p>
                        <small class="text-muted d-block mb-1"><?= lang('App.by') ?>
                            <?= esc($log['username'] ?? lang('App.system')) ?></small>
                        <small class="text-muted"
                            style="font-size: 0.8rem;"><?= date('M d, H:i', strtotime($log['created_at'] ?? 'now')) ?></small>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <p class="text-center text-muted"><?= lang('App.no_recent_activity') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>