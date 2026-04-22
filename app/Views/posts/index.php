<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= view('partials/breadcrumb', [
    'breadcrumbs' => [
        ['label' => lang('App.home'), 'url' => base_url()],
        ['label' => lang('App.blog')],
    ],
    'siteSettings' => $siteSettings ?? [],
]) ?>

<div class="bg-light py-5">
    <div class="container">
        <h1 class="fw-bold text-center display-5 mb-4"><?= lang('App.latest_news') ?></h1>
        <p class="lead text-center text-muted mb-0"><?= lang('App.news_subtitle') ?></p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <?php if (empty($posts)): ?>
            <div class="col-12 text-center text-muted py-5">
                <h4><?= lang('App.no_posts_found') ?></h4>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="col-md-4 mb-5">
                    <div class="card border-0 h-100 shadow-sm rounded-4 overflow-hidden">
                        <a href="<?= base_url('posts/' . $post['slug']) ?>" class="text-decoration-none">
                            <div class="overflow-hidden card-img-h-220">
                                <?php if ($post['image']): ?>
                                    <?= picture_tag($post['image'], esc($post['title']), ['class' => 'card-img-top w-100 h-100 object-fit-cover']) ?>
                                <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100">
                                        <i class="fas fa-newspaper fa-3x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </a>
                        <div class="card-body p-4">
                            <small class="text-primary-custom fw-bold text-uppercase d-block mb-2">
                                <?= date('M d, Y', strtotime($post['created_at'])) ?>
                            </small>
                            <h4 class="card-title fw-bold mb-3">
                                <a href="<?= base_url('posts/' . $post['slug']) ?>"
                                    class="text-decoration-none text-dark hover-primary">
                                    <?= esc($post['title']) ?>
                                </a>
                            </h4>
                            <p class="card-text text-muted">
                                <?= word_limiter(strip_tags($post['content']), 25) ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white border-0 px-4 pb-4">
                            <a href="<?= base_url('posts/' . $post['slug']) ?>"
                                class="text-decoration-none fw-bold text-primary-custom"><?= lang('App.read_article') ?> <i
                                    class="fas fa-arrow-right small ms-1"></i></a>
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
    "name": "<?= esc($title ?? 'Blog & News') ?>",
    "url": "<?= current_url() ?>",
    "description": "<?= esc($siteSettings['meta_description'] ?? '') ?>"<?php if (!empty($posts)): ?>,
    "mainEntity": {
        "@type": "ItemList",
        "itemListElement": [
            <?php foreach ($posts as $i => $post): ?>
            {
                "@type": "ListItem",
                "position": <?= $i + 1 ?>,
                "url": "<?= base_url('posts/' . $post['slug']) ?>",
                "name": "<?= esc($post['title']) ?>"
            }<?= ($i < count($posts) - 1) ? ',' : '' ?>
            <?php endforeach; ?>
        ]
    }<?php endif; ?>
}
</script>
<?= $this->endSection() ?>