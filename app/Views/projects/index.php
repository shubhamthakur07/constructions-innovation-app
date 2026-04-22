<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= view('partials/breadcrumb', [
    'breadcrumbs' => [
        ['label' => lang('App.home'),     'url' => base_url()],
        ['label' => lang('App.projects')],
    ],
    'siteSettings' => $siteSettings ?? [],
]) ?>

<div class="bg-light py-5">
    <div class="container">
        <h1 class="fw-bold text-center display-5 mb-4"><?= lang('App.our_projects') ?></h1>
        <p class="lead text-center text-muted mb-0"><?= lang('App.projects_subtitle') ?></p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <?php if (empty($projects)): ?>
            <div class="col-12 text-center text-muted py-5">
                <h4><?= lang('App.no_projects_found') ?></h4>
            </div>
        <?php else: ?>
            <?php foreach ($projects as $project): ?>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <a href="<?= base_url('projects/' . $project['slug']) ?>" class="text-decoration-none">
                            <div class="overflow-hidden position-relative card-img-h-250">
                                <?php if ($project['image']): ?>
                                    <?= picture_tag($project['image'], esc($project['title']), ['class' => 'card-img-top w-100 h-100 object-fit-cover']) ?>
                                <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-hammer fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">
                                <a href="<?= base_url('projects/' . $project['slug']) ?>"
                                    class="text-decoration-none text-dark hover-primary">
                                    <?= esc($project['title']) ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted small">
                                <?= word_limiter(strip_tags($project['content']), 20) ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white border-0 pb-3">
                            <a href="<?= base_url('projects/' . $project['slug']) ?>"
                                class="btn btn-outline-dark btn-sm w-100 text-uppercase fw-bold"><?= lang('App.view_details') ?></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="d-flex justify-content-center mt-5">
        <?= $pager->links() ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('ldJson') ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CollectionPage",
    "name": "<?= esc($title ?? 'Our Projects') ?>",
    "url": "<?= current_url() ?>",
    "description": "<?= esc($siteSettings['meta_description'] ?? '') ?>"<?php if (!empty($projects)): ?>,
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            <?php foreach ($projects as $i => $project): ?>
            {
                "@type": "ListItem",
                "position": <?= $i + 1 ?>,
                "url": "<?= base_url('projects/' . $project['slug']) ?>",
                "name": "<?= esc($project['title']) ?>"
            }<?= ($i < count($projects) - 1) ? ',' : '' ?>
            <?php endforeach; ?>
        ]
    }<?php endif; ?>
}
</script>
<?= $this->endSection() ?>