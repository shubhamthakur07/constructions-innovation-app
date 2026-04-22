<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= view('partials/breadcrumb', [
    'breadcrumbs' => [
        ['label' => lang('App.home'), 'url' => base_url()],
        ['label' => $page['title']],
    ],
    'siteSettings' => $siteSettings ?? [],
]) ?>

<div class="bg-light py-5">
    <div class="container">
        <h1 class="fw-bold text-center display-4 mb-0">
            <?= esc($page['title']) ?>
        </h1>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="content content-readable fs-5 text-secondary">
                <?= $page['content'] ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('ldJson') ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "<?= esc($page['title']) ?>",
    "url": "<?= current_url() ?>",
    "description": "<?= esc(word_limiter(strip_tags($page['content']), 30)) ?>",
    "isPartOf": {
        "@type": "WebSite",
        "name": "<?= esc($siteSettings['site_name'] ?? '') ?>",
        "url": "<?= base_url() ?>"
    }
}
</script>
<?= $this->endSection() ?>