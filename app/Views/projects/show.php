<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= view('partials/breadcrumb', [
    'breadcrumbs' => [
        ['label' => lang('App.home'),     'url' => base_url()],
        ['label' => lang('App.projects'), 'url' => base_url('projects')],
        ['label' => $project['title']],
    ],
    'siteSettings' => $siteSettings ?? [],
]) ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h1 class="display-4 fw-bold mb-4">
                <?= esc($project['title']) ?>
            </h1>

            <?php if ($project['image']): ?>
                <div class="mb-5 rounded-4 overflow-hidden shadow-sm">
                    <?= picture_tag($project['image'], esc($project['title']), ['class' => 'img-fluid w-100']) ?>
                </div>
            <?php endif; ?>

            <div class="content content-readable fs-5 text-secondary">
                <?= $project['content'] ?>
            </div>

            <div class="border-top mt-5 pt-4 d-flex justify-content-between text-muted small">
                <span><i class="fas fa-eye me-2"></i>
                    <?= $project['views'] ?> <?= lang('App.views') ?>
                </span>
                <span><?= lang('App.published_on') ?>
                    <?= date('M d, Y', strtotime($project['created_at'])) ?>
                </span>
            </div>

            <div class="mt-5 text-center">
                <a href="<?= base_url('contact') ?>"
                    class="btn btn-primary btn-lg px-5"><?= lang('App.interested_project') ?></a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('ldJson') ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "CreativeWork",
    "name": "<?= esc($project['title']) ?>",
    "url": "<?= current_url() ?>",
    "datePublished": "<?= date('c', strtotime($project['created_at'])) ?>",
    <?php if (!empty($project['updated_at'])): ?>
    "dateModified": "<?= date('c', strtotime($project['updated_at'])) ?>",
    <?php endif; ?>
    <?php if (!empty($project['image'])): ?>
    "image": "<?= base_url($project['image']) ?>",
    <?php endif; ?>
    "description": "<?= esc(word_limiter(strip_tags($project['content']), 30)) ?>",
    "author": {
        "@type": "Organization",
        "name": "<?= esc($siteSettings['org_name'] ?? $siteSettings['site_name'] ?? '') ?>",
        "url": "<?= base_url() ?>"
    },
    "provider": {
        "@type": "Organization",
        "name": "<?= esc($siteSettings['org_name'] ?? $siteSettings['site_name'] ?? '') ?>",
        "url": "<?= base_url() ?>"
    },
    "interactionStatistic": {
        "@type": "InteractionCounter",
        "interactionType": "https://schema.org/WatchAction",
        "userInteractionCount": "<?= (int) $project['views'] ?>"
    }
}
</script>
<?= $this->endSection() ?>