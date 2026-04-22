<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= view('partials/breadcrumb', [
    'breadcrumbs' => [
        ['label' => lang('App.home'), 'url' => base_url()],
        ['label' => lang('App.blog'), 'url' => base_url('posts')],
        ['label' => $post['title']],
    ],
    'siteSettings' => $siteSettings ?? [],
]) ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <span class="badge bg-primary-custom text-white mb-2 text-uppercase"><?= lang('App.news') ?></span>
                <h1 class="display-4 fw-bold mb-3">
                    <?= esc($post['title']) ?>
                </h1>
                <div class="text-muted small">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <?= date('F d, Y', strtotime($post['created_at'])) ?>
                    <span class="mx-2">|</span>
                    <i class="fas fa-eye me-2"></i>
                    <?= $post['views'] ?> <?= lang('App.views') ?>
                </div>
            </div>

            <?php if ($post['image']): ?>
                <div class="mb-5 rounded-4 overflow-hidden shadow-sm">
                    <?= picture_tag($post['image'], esc($post['title']), ['class' => 'img-fluid w-100']) ?>
                </div>
            <?php endif; ?>

            <div class="content content-readable fs-5 text-secondary">
                <?= $post['content'] ?>
            </div>

            <div class="border-top mt-5 pt-4 text-center">
                <h5 class="fw-bold mb-3"><?= lang('App.share_article') ?></h5>
                <div class="d-flex justify-content-center gap-3">
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= current_url() ?>" target="_blank"
                        class="btn btn-outline-primary rounded-circle share-btn-circle"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com/intent/tweet?text=<?= esc($post['title']) ?>&url=<?= current_url() ?>"
                        target="_blank" class="btn btn-outline-info rounded-circle share-btn-circle"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?= current_url() ?>&title=<?= esc($post['title']) ?>"
                        target="_blank" class="btn btn-outline-primary rounded-circle share-btn-circle"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('ldJson') ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "BlogPosting",
    "headline": "<?= esc($post['title']) ?>",
    "url": "<?= current_url() ?>",
    "datePublished": "<?= date('c', strtotime($post['created_at'])) ?>",
    <?php if (!empty($post['updated_at'])): ?>
    "dateModified": "<?= date('c', strtotime($post['updated_at'])) ?>",
    <?php endif; ?>
    <?php if (!empty($post['image'])): ?>
    "image": "<?= base_url($post['image']) ?>",
    <?php endif; ?>
    "description": "<?= esc(word_limiter(strip_tags($post['content']), 30)) ?>",
    "author": {
        "@type": "Organization",
        "name": "<?= esc($siteSettings['org_name'] ?? $siteSettings['site_name'] ?? '') ?>",
        "url": "<?= base_url() ?>"
    },
    "publisher": {
        "@type": "Organization",
        "name": "<?= esc($siteSettings['org_name'] ?? $siteSettings['site_name'] ?? '') ?>",
        "url": "<?= base_url() ?>"<?php if (!empty($siteSettings['org_logo'])): ?>,
        "logo": {
            "@type": "ImageObject",
            "url": "<?= base_url($siteSettings['org_logo']) ?>"
        }<?php endif; ?>
    },
    "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "<?= current_url() ?>"
    },
    "interactionStatistic": {
        "@type": "InteractionCounter",
        "interactionType": "https://schema.org/WatchAction",
        "userInteractionCount": "<?= (int) $post['views'] ?>"
    }
}
</script>
<?= $this->endSection() ?>