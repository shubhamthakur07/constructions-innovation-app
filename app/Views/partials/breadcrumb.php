<?php
/**
 * Reusable Breadcrumb Component with SEO JSON-LD
 *
 * Usage: echo view('partials/breadcrumb', ['breadcrumbs' => [
 *     ['label' => 'Home',     'url' => base_url()],
 *     ['label' => 'Projects', 'url' => base_url('projects')],
 *     ['label' => 'My Project'],  // last item (active, no url)
 * ]]);
 */
$breadcrumbs = $breadcrumbs ?? [];
if (empty($breadcrumbs)) return;
$settings = $siteSettings ?? [];
?>

<!-- Breadcrumb Navigation -->
<div class="ci-breadcrumb">
    <div class="container">
        <nav aria-label="<?= lang('App.breadcrumb_label') ?? 'Breadcrumb' ?>">
            <ol class="ci-breadcrumb-list" itemscope itemtype="https://schema.org/BreadcrumbList">
                <?php foreach ($breadcrumbs as $i => $crumb): ?>
                <?php $isLast = ($i === count($breadcrumbs) - 1); ?>
                <li class="ci-breadcrumb-item<?= $isLast ? ' active' : '' ?>" itemprop="itemListElement" itemscope
                    itemtype="https://schema.org/ListItem">
                    <?php if (!$isLast && !empty($crumb['url'])): ?>
                    <a href="<?= esc($crumb['url'], 'attr') ?>" itemprop="item">
                        <?php if ($i === 0): ?>
                        <i class="fas fa-home ci-breadcrumb-home-icon" aria-hidden="true"></i>
                        <?php endif; ?>
                        <span itemprop="name"><?= esc($crumb['label']) ?></span>
                    </a>
                    <?php else: ?>
                    <span aria-current="page">
                        <span itemprop="name"><?= esc($crumb['label']) ?></span>
                    </span>
                    <?php endif; ?>
                    <meta itemprop="position" content="<?= $i + 1 ?>" />
                </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    </div>
</div>

<!-- Breadcrumb JSON-LD for SEO -->
<?php
$_bcJsonLdItems = [];
foreach ($breadcrumbs as $_bcIdx => $_bcCrumb) {
    $_bcIsLast = ($_bcIdx === count($breadcrumbs) - 1);
    $_bcItem = [
        '@type'    => 'ListItem',
        'position' => $_bcIdx + 1,
        'name'     => $_bcCrumb['label'],
    ];
    // Google: omit "item" for the last breadcrumb; Google uses the page URL automatically
    if (!$_bcIsLast && !empty($_bcCrumb['url'])) {
        $_bcItem['item'] = $_bcCrumb['url'];
    }
    $_bcJsonLdItems[] = $_bcItem;
}
$_bcJsonLd = [
    '@context'        => 'https://schema.org',
    '@type'           => 'BreadcrumbList',
    'itemListElement' => $_bcJsonLdItems,
];
?>
<script type="application/ld+json">
<?= json_encode($_bcJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
</script>