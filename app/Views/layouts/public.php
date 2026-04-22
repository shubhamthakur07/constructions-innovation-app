<?php
// Settings are injected via BaseController as 'siteSettings'
$settings = $siteSettings ?? [];
$currentUrl = current_url();
$ogTitle = $title ?? $settings['site_name'] ?? 'Constructions Innovation';
$ogDesc = $settings['meta_description'] ?? '';
$ogImage = !empty($settings['og_image']) ? base_url($settings['og_image']) : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- DNS Prefetch & Preconnect (only origins still loaded from CDN) -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <title><?= esc($title ?? 'Welcome') ?> - <?= esc($settings['site_name'] ?? 'Constructions Innovation') ?></title>

    <!-- Meta Tags -->
    <meta name="description" content="<?= esc($settings['meta_description'] ?? '') ?>">
    <meta name="keywords" content="<?= esc($settings['meta_keywords'] ?? '') ?>">
    <meta name="author" content="<?= esc($settings['site_name'] ?? 'Constructions Innovation') ?>">
    <link rel="canonical" href="<?= $currentUrl ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= esc($ogTitle) ?>">
    <meta property="og:description" content="<?= esc($ogDesc) ?>">
    <meta property="og:url" content="<?= $currentUrl ?>">
    <meta property="og:site_name" content="<?= esc($settings['site_name'] ?? '') ?>">
    <?php if ($ogImage): ?>
    <meta property="og:image" content="<?= $ogImage ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($ogTitle) ?>">
    <meta name="twitter:description" content="<?= esc($ogDesc) ?>">
    <?php if ($ogImage): ?>
    <meta name="twitter:image" content="<?= $ogImage ?>">
    <?php endif; ?>

    <!-- PWA -->
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="<?= esc($settings['theme_color'] ?? '#ff6600') ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?= esc($settings['app_short_name'] ?? 'App') ?>">
    <?php if (!empty($settings['pwa_icon_192'])): ?>
    <link rel="apple-touch-icon" href="<?= base_url($settings['pwa_icon_192']) ?>">
    <?php endif; ?>

    <!-- Favicon -->
    <?php if (!empty($settings['site_favicon'])): ?>
    <link rel="icon" href="<?= base_url($settings['site_favicon']) ?>">
    <?php endif; ?>

    <!-- LD-JSON Structured Data: Organization (skipped when page provides a more specific type) -->
    <?php
    // Build sameAs array filtering out empty values
    $sameAsLinks = array_values(array_filter([
        $settings['facebook_url'] ?? '',
        $settings['twitter_url'] ?? '',
        $settings['instagram_url'] ?? '',
        $settings['linkedin_url'] ?? '',
    ]));
    ?>
    <?php if (empty($skipGlobalOrgSchema)): ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?= esc($settings['org_name'] ?? $settings['site_name'] ?? '') ?>",
        "url": "<?= base_url() ?>",
        "logo": "<?= !empty($settings['org_logo']) ? base_url($settings['org_logo']) : '' ?>"
        <?php if (!empty($settings['org_contact'] ?? $settings['site_phone'] ?? '')): ?>,
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "<?= esc($settings['org_contact'] ?? $settings['site_phone'] ?? '') ?>",
            "contactType": "Customer Support"
        }
        <?php endif; ?><?php if (!empty($sameAsLinks)): ?>,
        "sameAs": <?= json_encode($sameAsLinks, JSON_UNESCAPED_SLASHES) ?>
        <?php endif; ?>
    }
    </script>
    <?php endif; ?>

    <!-- LD-JSON: WebSite with SearchAction -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebSite",
        "name": "<?= esc($settings['site_name'] ?? '') ?>",
        "url": "<?= base_url() ?>"
    }
    </script>

    <!-- LD-JSON: BreadcrumbList (generic fallback – skipped when page provides its own) -->
    <?php if (empty($breadcrumbProvided)): ?>
    <?php
    $_fbBcItems = [
        [
            '@type'    => 'ListItem',
            'position' => 1,
            'name'     => $settings['site_name'] ?? 'Home',
            'item'     => base_url(),
        ],
    ];
    // Google: omit "item" for the last breadcrumb; Google uses the page URL automatically
    if (!empty($title) && $title !== lang('App.home')) {
        $_fbBcItems[] = [
            '@type'    => 'ListItem',
            'position' => 2,
            'name'     => $title,
        ];
    }
    $_fbBcJson = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => $_fbBcItems,
    ];
    ?>
    <script type="application/ld+json">
    <?= json_encode($_fbBcJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
    </script>
    <?php endif; ?>

    <!-- Page-specific LD-JSON (rendered by each view) -->
    <?= $this->renderSection('ldJson') ?>

    <!-- LCP image preload (injected by page views for critical hero images) -->
    <?= $this->renderSection('preload') ?>

    <!-- ═══════ CRITICAL CSS (inlined for instant FCP) ═══════ -->
    <?php
    $criticalCssPath = FCPATH . 'assets/website/css/critical.css';
    if (is_file($criticalCssPath)):
    ?>
    <style><?= file_get_contents($criticalCssPath) ?></style>
    <?php else: ?>
    <!-- Fallback minimal critical CSS -->
    <style>
    :root{--ci-primary:#ff6600;--primary-color:#ff6600}
    *,::after,::before{box-sizing:border-box}
    body{margin:0;font-family:'Manrope',system-ui,-apple-system,sans-serif;font-size:1rem;line-height:1.5;color:#333;background:#fff}
    img{max-width:100%}picture{display:contents}
    .ci-page-wrapper{display:flex;flex-direction:column;min-height:100vh}
    .ci-navbar{background:#fff;box-shadow:0 2px 20px rgba(0,0,0,.06);z-index:1030;width:100%}
    .ci-hero-slider{position:relative;width:100%;min-height:70vh;overflow:hidden;background:#000}
    .ci-hero-slide{position:absolute;inset:0;opacity:0;visibility:hidden;z-index:1}
    .ci-hero-slide--active{opacity:1;visibility:visible;z-index:2}
    .ci-hero-slide__bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:1}
    .ci-hero-slide__overlay{position:absolute;inset:0;z-index:2}
    .ci-hero-slide__content{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;text-align:center;z-index:3;padding:2rem 1rem}
    .container{width:100%;padding-right:.75rem;padding-left:.75rem;margin:0 auto}
    .d-flex{display:flex!important}.d-none{display:none!important}.sticky-top{position:sticky;top:0;z-index:1020}
    .min-vh-100{min-height:100vh!important}.flex-column{flex-direction:column!important}.flex-grow-1{flex-grow:1!important}
    </style>
    <?php endif; ?>

    <!-- ═══════ DEFERRED CSS (non-render-blocking) ═══════ -->
    <!-- Bootstrap 5.3 (self-hosted) -->
    <link href="<?= base_url('assets/website/css/bootstrap.min.css') ?>" rel="stylesheet">

    <!-- Custom CSS: ALL chunks deferred (critical CSS covers above-fold) -->
    <?php
    $styleChunks = chunk_urls('assets/website/css/style.css', []);
    ?>
    <?php if (!empty($styleChunks)): ?>
        <?php foreach ($styleChunks as $chunk): ?>
    <link href="<?= $chunk['url'] ?>" rel="stylesheet"
        media="print" onload="this.media='all'">
    <noscript><link href="<?= $chunk['url'] ?>" rel="stylesheet"></noscript>
        <?php endforeach; ?>
    <?php else: ?>
    <link href="<?= asset_url('assets/website/css/style.css') ?>" rel="stylesheet"
        media="print" onload="this.media='all'">
    <noscript><link href="<?= asset_url('assets/website/css/style.css') ?>" rel="stylesheet"></noscript>
    <?php endif; ?>

    <!-- Pages CSS (contact, error pages, shared page styles – deferred) -->
    <link href="<?= asset_url('assets/website/css/pages.css') ?>" rel="stylesheet"
        media="print" onload="this.media='all'">
    <noscript><link href="<?= asset_url('assets/website/css/pages.css') ?>" rel="stylesheet"></noscript>

    <!-- Google Fonts (deferred, font-display:optional prevents CLS from font swap) -->
    <link rel="preload" as="style"
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=optional">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=optional" rel="stylesheet"
        media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=optional"
            rel="stylesheet">
    </noscript>

    <!-- FontAwesome (deferred – icons are decorative, not critical) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </noscript>

    <!-- Animate.css (deferred - only needed after interaction) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" media="print"
        onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    </noscript>

    <?= $this->renderSection('styles') ?>

    <!-- Custom Header Scripts -->
    <?php if (!empty($settings['header_scripts'])): ?>
    <?= $settings['header_scripts'] ?>
    <?php endif; ?>

    <!-- Google Analytics (delayed to reduce TBT & initial JS payload) -->
    <?php if (!empty($settings['google_analytics'])): ?>
    <script>
    (function(){var d=false;function loadGA(){if(d)return;d=true;
    var c=document.createElement('div');c.innerHTML=<?= json_encode($settings['google_analytics']) ?>;
    var scripts=c.querySelectorAll('script');scripts.forEach(function(s){var n=document.createElement('script');
    if(s.src){n.src=s.src;n.async=true;}else{n.textContent=s.textContent;}document.head.appendChild(n);});
    }var events=['scroll','click','touchstart','keydown'];events.forEach(function(e){document.addEventListener(e,loadGA,{once:true,passive:true});});setTimeout(loadGA,5000);})();
    </script>
    <?php endif; ?>
</head>

<body>
    <div class="ci-page-wrapper d-flex flex-column min-vh-100">

        <!-- Top Bar -->
        <?php if (!empty($settings['site_phone']) || !empty($settings['site_email'])): ?>
        <div class="ci-topbar d-none d-xl-block">
            <div class="container">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="ci-topbar-left">
                        <?php if (!empty($settings['site_phone'])): ?>
                        <a href="tel:<?= esc($settings['site_phone']) ?>"><i class="fas fa-phone-alt me-1"></i>
                            <?= esc($settings['site_phone']) ?></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['site_email'])): ?>
                        <a href="mailto:<?= esc($settings['site_email']) ?>"><i class="fas fa-envelope me-1"></i>
                            <?= esc($settings['site_email']) ?></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['site_address'])): ?>
                        <a href="https://www.google.com/maps/dir//Alliance+Partners+International+Entreprise+de+construction+et+r%C3%A9novation+14+Av.+de+Corbera+75012+Paris+France/@48.8667474,2.367897,17z/data=!4m5!4m4!1m0!1m2!1m1!1s0x47e673e09912b8af:0x97546c9002a15011"
                            target="_blank" rel="noopener noreferrer"><i class="fas fa-map-marker-alt me-1"></i>
                            <?= esc($settings['site_address']) ?></a>
                        <?php endif; ?>
                    </div>
                    <div class="ci-topbar-right">
                        <?php if (!empty($settings['facebook_url'])): ?>
                        <a href="<?= esc($settings['facebook_url']) ?>" target="_blank" aria-label="Facebook"><i
                                class="fab fa-facebook-f"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['instagram_url'])): ?>
                        <a href="<?= esc($settings['instagram_url']) ?>" target="_blank" aria-label="Instagram"><i
                                class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['linkedin_url'])): ?>
                        <a href="<?= esc($settings['linkedin_url']) ?>" target="_blank" aria-label="LinkedIn"><i
                                class="fab fa-linkedin-in"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($settings['twitter_url'])): ?>
                        <a href="<?= esc($settings['twitter_url']) ?>" target="_blank" aria-label="Twitter"><i
                                class="fab fa-twitter"></i></a>
                        <?php endif; ?>
                        <?php
                        $topbarSocialLinks = json_decode($settings['custom_social_links'] ?? '[]', true);
                        if (!empty($topbarSocialLinks) && is_array($topbarSocialLinks)):
                            foreach ($topbarSocialLinks as $topbarSocial):
                                if (!empty($topbarSocial['url'])):
                        ?>
                        <a href="<?= esc($topbarSocial['url']) ?>" target="_blank" aria-label="<?= esc($topbarSocial['platform'] ?? '') ?>">
                            <i class="<?= esc($topbarSocial['icon'] ?? 'fas fa-link') ?>"></i>
                        </a>
                        <?php endif; endforeach; endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Main Navbar -->
        <nav class="ci-navbar sticky-top">
            <div class="container">
                <!-- Top Row: Logo + CTA + Mobile Toggle -->
                <div class="ci-navbar-top">
                    <!-- Logo -->
                    <a class="ci-navbar-brand" href="<?= base_url() ?>">
                        <?php if (!empty($settings['site_logo'])): ?>
                        <img src="<?= optimized_url($settings['site_logo']) ?>"
                            alt="<?= esc($settings['site_name'] ?? 'Logo') ?>"
                            width="289" height="68">
                        <?php else: ?>
                        <span
                            class="ci-brand-text"><?= esc($settings['site_name'] ?? 'Constructions Innovation') ?></span>
                        <?php endif; ?>
                    </a>

                    <!-- Desktop: CTA button in top row -->
                    <div class="ci-navbar-top-right d-none d-xl-flex">
                        <?php if (!empty($settings['site_phone'])): ?>
                        <a href="tel:<?= esc($settings['site_phone']) ?>" class="ci-navbar-phone-compact">
                            <span class="ci-phone-icon-sm"><i class="fas fa-phone-alt"></i></span>
                            <span><?= esc($settings['site_phone']) ?></span>
                        </a>
                        <?php endif; ?>
                        <?php
                        // Find CTA button from header menu and render it in the top row
                        $ctaItem = null;
                        if (!empty($headerMenu)) {
                            foreach ($headerMenu as $_mi) {
                                if (($_mi['type'] ?? '') === 'button') {
                                    $ctaItem = $_mi;
                                    break;
                                }
                            }
                        }
                        if ($ctaItem):
                            $ctaUrl = filter_var($ctaItem['url'], FILTER_VALIDATE_URL) ? $ctaItem['url'] : base_url(ltrim($ctaItem['url'], '/'));
                        ?>
                        <a class="ci-navbar-cta" href="<?= $ctaUrl ?>" target="<?= $ctaItem['target'] ?>">
                            <i class="fas fa-calendar-check me-1"></i> <?= esc($ctaItem['title']) ?>
                        </a>
                        <?php endif; ?>
                    </div>

                    <!-- Right side: phone (tablet) + toggle (mobile/tablet) -->
                    <div class="ci-navbar-right d-xl-none">
                        <?php if (!empty($settings['site_phone'])): ?>
                        <a href="tel:<?= esc($settings['site_phone']) ?>"
                            class="ci-navbar-phone d-none d-md-flex">
                            <span class="ci-phone-icon"><i class="fas fa-phone-alt"></i></span>
                            <span class="ci-phone-text"><?= esc($settings['site_phone']) ?></span>
                        </a>
                        <?php endif; ?>
                        <!-- Mobile Toggle -->
                        <button class="ci-navbar-toggle" type="button" id="mobileMenuToggle"
                            aria-label="Toggle menu">
                            <span class="ci-hamburger">
                                <span></span><span></span><span></span>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Bottom Row: Desktop Navigation Links -->
                <div class="ci-navbar-bottom d-none d-xl-block">
                    <div class="ci-navbar-menu">
                        <?php if (!empty($headerMenu)): ?>
                        <?php foreach ($headerMenu as $item): ?>
                        <?php
                            // Skip buttons — they're rendered in the top row
                            if (($item['type'] ?? '') === 'button') continue;

                            $hasChildren = !empty($item['children']);
                            $isExternal = filter_var($item['url'], FILTER_VALIDATE_URL);
                            $url = $isExternal ? $item['url'] : base_url(ltrim($item['url'], '/'));
                            $currentPath = trim(uri_string(), '/');
                            $itemPath = trim($item['url'], '/#');

                            if ($item['url'] === '#' || $item['url'] === '') {
                                $isActive = false;
                                if ($hasChildren) {
                                    foreach ($item['children'] as $_child) {
                                        $_childPath = trim($_child['url'], '/');
                                        if ($_childPath !== '' && ($currentPath === $_childPath || str_starts_with($currentPath, $_childPath . '/'))) {
                                            $isActive = true;
                                            break;
                                        }
                                    }
                                }
                            } else {
                                $isActive = !$isExternal && $itemPath !== '' && ($currentPath === $itemPath || str_starts_with($currentPath, $itemPath . '/'));
                            }
                            $target = $item['target'];
                            ?>

                        <?php if ($hasChildren): ?>
                        <div class="ci-mega-dropdown">
                            <a class="ci-nav-link ci-has-dropdown <?= $isActive ? 'active' : '' ?>" href="<?= $url ?>"
                                role="button">
                                <?= esc($item['title']) ?> <i class="fas fa-chevron-down ci-dropdown-arrow"></i>
                            </a>
                            <div class="ci-mega-panel">
                                <div class="ci-mega-panel-inner">
                                    <div class="ci-mega-grid">
                                        <?php
                                                $children = $item['children'];
                                                $columns = array_chunk($children, 8);
                                                foreach ($columns as $col):
                                                ?>
                                        <div class="ci-mega-col">
                                            <?php foreach ($col as $child):
                                                        $childUrl = filter_var($child['url'], FILTER_VALIDATE_URL) ? $child['url'] : base_url($child['url']);
                                                    ?>
                                            <a href="<?= $childUrl ?>" class="ci-mega-link"
                                                target="<?= $child['target'] ?>">
                                                <?= esc($child['title']) ?>
                                            </a>
                                            <?php endforeach; ?>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                        <a class="ci-nav-link <?= $isActive ? 'active' : '' ?>" href="<?= $url ?>"
                            target="<?= $target ?>">
                            <?= esc($item['title']) ?>
                        </a>
                        <?php endif; ?>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <a class="ci-nav-link" href="<?= base_url() ?>"><?= lang('App.home') ?></a>
                        <a class="ci-nav-link" href="<?= base_url('projects') ?>"><?= lang('App.projects') ?></a>
                        <a class="ci-nav-link" href="<?= base_url('posts') ?>"><?= lang('App.blog') ?></a>
                        <a class="ci-nav-link" href="<?= base_url('contact') ?>"><?= lang('App.contact') ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

                    <!-- Mobile Drawer Overlay -->
                    <div class="ci-drawer-overlay" id="drawerOverlay"></div>
        </nav>

        <!-- Slide-Out Mobile Drawer -->
        <div class="ci-drawer d-xl-none" id="mobileDrawer">
            <div class="ci-drawer-header">
                <a class="ci-drawer-brand" href="<?= base_url() ?>">
                    <?php if (!empty($settings['site_logo'])): ?>
                    <img src="<?= optimized_url($settings['site_logo']) ?>"
                        alt="<?= esc($settings['site_name'] ?? 'Logo') ?>"
                        width="289" height="68">
                    <?php else: ?>
                    <span
                        class="ci-drawer-brand-text"><?= esc($settings['site_name'] ?? 'Constructions Innovation') ?></span>
                    <?php endif; ?>
                </a>
                <button class="ci-drawer-close" id="drawerClose" aria-label="Close menu">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <nav class="ci-drawer-nav">
                <?php if (!empty($headerMenu)): ?>
                <?php foreach ($headerMenu as $item): ?>
                <?php
                    $hasChildren = !empty($item['children']);
                    $isExternal = filter_var($item['url'], FILTER_VALIDATE_URL);
                    $url = $isExternal ? $item['url'] : base_url(ltrim($item['url'], '/'));
                    $currentPath = trim(uri_string(), '/');
                    $itemPath = trim($item['url'], '/#');

                    if ($item['url'] === '#' || $item['url'] === '') {
                        $isActive = false;
                        if ($hasChildren) {
                            foreach ($item['children'] as $_child) {
                                $_childPath = trim($_child['url'], '/');
                                if ($_childPath !== '' && ($currentPath === $_childPath || str_starts_with($currentPath, $_childPath . '/'))) {
                                    $isActive = true;
                                    break;
                                }
                            }
                        }
                    } else {
                        $isActive = !$isExternal && $itemPath !== '' && ($currentPath === $itemPath || str_starts_with($currentPath, $itemPath . '/'));
                    }
                    $target = $item['target'];
                    ?>
                <?php if ($hasChildren): ?>
                <div class="ci-drawer-dropdown">
                    <div class="ci-drawer-dropdown-toggle">
                        <a href="<?= $url ?>" target="<?= $target ?>"
                            class="ci-drawer-link <?= $isActive ? 'active' : '' ?>">
                            <?= esc($item['title']) ?>
                        </a>
                        <button class="ci-drawer-arrow" aria-label="Expand submenu"><i
                                class="fas fa-chevron-down"></i></button>
                    </div>
                    <div class="ci-drawer-submenu">
                        <?php foreach ($item['children'] as $child):
                                    $childUrl = filter_var($child['url'], FILTER_VALIDATE_URL) ? $child['url'] : base_url($child['url']);
                                ?>
                        <a href="<?= $childUrl ?>" target="<?= $child['target'] ?>"
                            class="ci-drawer-sublink"><?= esc($child['title']) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php elseif ($item['type'] === 'button'): ?>
                <a class="ci-drawer-cta" href="<?= $url ?>" target="<?= $target ?>">
                    <i class="fas fa-calendar-check me-2"></i> <?= esc($item['title']) ?>
                </a>
                <?php else: ?>
                <a class="ci-drawer-link <?= $isActive ? 'active' : '' ?>" href="<?= $url ?>"
                    target="<?= $target ?>"><?= esc($item['title']) ?></a>
                <?php endif; ?>
                <?php endforeach; ?>
                <?php else: ?>
                <a class="ci-drawer-link" href="<?= base_url() ?>"><?= lang('App.home') ?></a>
                <a class="ci-drawer-link" href="<?= base_url('projects') ?>"><?= lang('App.projects') ?></a>
                <a class="ci-drawer-link" href="<?= base_url('posts') ?>"><?= lang('App.blog') ?></a>
                <a class="ci-drawer-link" href="<?= base_url('contact') ?>"><?= lang('App.contact') ?></a>
                <?php endif; ?>
            </nav>
            <div class="ci-drawer-footer">
                <?php if (!empty($settings['site_phone'])): ?>
                <a href="tel:<?= esc($settings['site_phone']) ?>" class="ci-drawer-contact">
                    <i class="fas fa-phone-alt"></i> <?= esc($settings['site_phone']) ?>
                </a>
                <?php endif; ?>
                <?php if (!empty($settings['site_email'])): ?>
                <a href="mailto:<?= esc($settings['site_email']) ?>" class="ci-drawer-contact">
                    <i class="fas fa-envelope"></i> <?= esc($settings['site_email']) ?>
                </a>
                <?php endif; ?>
                <div class="ci-drawer-social">
                    <?php if (!empty($settings['facebook_url'])): ?>
                    <a href="<?= esc($settings['facebook_url']) ?>" target="_blank" aria-label="Facebook"><i
                            class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($settings['instagram_url'])): ?>
                    <a href="<?= esc($settings['instagram_url']) ?>" target="_blank" aria-label="Instagram"><i
                            class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($settings['linkedin_url'])): ?>
                    <a href="<?= esc($settings['linkedin_url']) ?>" target="_blank" aria-label="LinkedIn"><i
                            class="fab fa-linkedin-in"></i></a>
                    <?php endif; ?>
                    <?php if (!empty($settings['twitter_url'])): ?>
                    <a href="<?= esc($settings['twitter_url']) ?>" target="_blank" aria-label="Twitter"><i
                            class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                    <?php
                    $drawerSocialLinks = json_decode($settings['custom_social_links'] ?? '[]', true);
                    if (!empty($drawerSocialLinks) && is_array($drawerSocialLinks)):
                        foreach ($drawerSocialLinks as $drawerSocial):
                            if (!empty($drawerSocial['url'])):
                    ?>
                    <a href="<?= esc($drawerSocial['url']) ?>" target="_blank" aria-label="<?= esc($drawerSocial['platform'] ?? '') ?>">
                        <i class="<?= esc($drawerSocial['icon'] ?? 'fas fa-link') ?>"></i>
                    </a>
                    <?php endif; endforeach; endif; ?>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <main class="flex-grow-1">
            <?= $this->renderSection('content') ?>
        </main>

        <!-- Newsletter CTA Banner -->
        <section class="footer-cta">
            <div class="container">
                <div class="cta-inner">
                    <div class="cta-pattern"></div>
                    <div class="row align-items-center position-relative">
                        <div class="col-lg-6 mb-4 mb-lg-0">
                            <div class="d-flex align-items-center mb-2">
                                <div class="cta-icon-box me-3">
                                    <i class="fas fa-hard-hat"></i>
                                </div>
                                <div>
                                    <h3 class="text-white fw-bold mb-1"><?= lang('App.newsletter_title') ?></h3>
                                    <p class="text-white-50 mb-0"><?= lang('App.newsletter_desc') ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <form id="newsletter-form" class="cta-form">
                                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                                <?php if (!empty($turnstileSiteKey)): ?>
                                <div class="cf-turnstile mb-2" data-sitekey="<?= esc($turnstileSiteKey, 'attr') ?>" data-size="flexible" data-theme="dark"></div>
                                <?php endif; ?>
                                <div class="input-group">
                                    <input type="email" name="email" class="form-control"
                                        placeholder="<?= lang('App.your_email') ?>" required>
                                    <button class="btn btn-cta" type="submit">
                                        <span class="btn-text"><?= lang('App.subscribe') ?> <i
                                                class="fas fa-arrow-right ms-2"></i></span>
                                        <span class="btn-loader d-none"><i
                                                class="fas fa-circle-notch fa-spin"></i></span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer>
            <!-- Diagonal Top Edge -->
            <div class="footer-edge"></div>

            <div class="container footer-main">
                <div class="row">
                    <!-- Column 1: Brand -->
                    <div class="col-lg-4 col-md-6 mb-5 mb-lg-0 pe-lg-5">
                        <div class="footer-logo-holder mb-4">
                            <?php if (!empty($settings['site_logo'])): ?>
                            <img src="<?= optimized_url($settings['site_logo']) ?>"
                                alt="<?= esc($settings['site_name'] ?? 'Logo') ?>" class="footer-logo"
                                width="160" height="45">
                            <?php else: ?>
                            <span class="footer-logo-text">
                                <?= isset($settings['site_name']) ? strtoupper(esc($settings['site_name'])) : 'CONSTRUCTION' ?>
                            </span>
                            <?php endif; ?>
                        </div>
                        <p class="footer-desc">
                            <?= esc($settings['footer_text'] ?? '') ?>
                        </p>
                        <div class="footer-social">
                            <?php if (!empty($settings['facebook_url'])): ?>
                            <a href="<?= esc($settings['facebook_url']) ?>" target="_blank" aria-label="Facebook"><i
                                    class="fab fa-facebook-f"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($settings['twitter_url'])): ?>
                            <a href="<?= esc($settings['twitter_url']) ?>" target="_blank" aria-label="Twitter"><i
                                    class="fab fa-twitter"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($settings['instagram_url'])): ?>
                            <a href="<?= esc($settings['instagram_url']) ?>" target="_blank" aria-label="Instagram"><i
                                    class="fab fa-instagram"></i></a>
                            <?php endif; ?>
                            <?php if (!empty($settings['linkedin_url'])): ?>
                            <a href="<?= esc($settings['linkedin_url']) ?>" target="_blank" aria-label="LinkedIn"><i
                                    class="fab fa-linkedin-in"></i></a>
                            <?php endif; ?>
                            <?php
                        $customLinks = json_decode($settings['custom_social_links'] ?? '[]', true);
                        if (!empty($customLinks) && is_array($customLinks)):
                            foreach ($customLinks as $link):
                                if (!empty($link['url'])):
                        ?>
                            <a href="<?= esc($link['url']) ?>" target="_blank"
                                aria-label="<?= esc($link['platform'] ?? '') ?>">
                                <i class="<?= esc($link['icon'] ?? 'fas fa-link') ?>"></i>
                            </a>
                            <?php endif; endforeach; endif; ?>
                        </div>
                    </div>

                    <!-- Column 2: Contact -->
                    <div class="col-lg-3 col-md-6 col-6 mb-5 mb-lg-0 footer-col-accordion">
                        <h3 class="footer-heading">
                            <?= lang('App.contact_us') ?>
                        </h3>
                        <div class="footer-accordion-body">
                            <?php if (!empty($settings['site_address'])): ?>
                            <div class="footer-info-block">
                                <div class="footer-info-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <span class="footer-info-label"><?= lang('App.address') ?></span>
                                    <a href="https://www.google.com/maps/dir//Alliance+Partners+International+Entreprise+de+construction+et+r%C3%A9novation+14+Av.+de+Corbera+75012+Paris+France/@48.8667474,2.367897,17z/data=!4m5!4m4!1m0!1m2!1m1!1s0x47e673e09912b8af:0x97546c9002a15011"
                                        target="_blank" rel="noopener noreferrer"
                                        class="footer-info-value"><?= esc($settings['site_address']) ?></a>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($settings['site_phone'])): ?>
                            <div class="footer-info-block">
                                <div class="footer-info-icon"><i class="fas fa-phone-alt"></i></div>
                                <div>
                                    <span class="footer-info-label"><?= lang('App.phone') ?></span>
                                    <a href="tel:<?= esc($settings['site_phone']) ?>"
                                        class="footer-info-value"><?= esc($settings['site_phone']) ?></a>
                                </div>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($settings['site_email'])): ?>
                            <div class="footer-info-block">
                                <div class="footer-info-icon"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <span class="footer-info-label"><?= lang('App.email') ?></span>
                                    <a href="mailto:<?= esc($settings['site_email']) ?>"
                                        class="footer-info-value"><?= esc($settings['site_email']) ?></a>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Column 3: Quick Links -->
                    <div class="col-lg-2 col-md-6 col-6 mb-5 mb-lg-0 footer-col-accordion">
                        <h3 class="footer-heading">
                            <?= lang('App.useful_links') ?>
                        </h3>
                        <div class="footer-accordion-body">
                            <ul class="footer-link-list">
                                <li><a href="<?= base_url() ?>"><?= lang('App.home') ?></a></li>
                                <li><a href="<?= base_url('projects') ?>"><?= lang('App.projects') ?></a></li>
                                <li><a href="<?= base_url('posts') ?>"><?= lang('App.blog') ?></a></li>
                                <li><a href="<?= base_url('contact') ?>"><?= lang('App.contact') ?></a></li>
                            </ul>
                        </div>
                    </div>

                    <!-- Column 4: Working Hours / Extra -->
                    <div class="col-lg-3 col-md-6 footer-col-accordion">
                        <h3 class="footer-heading">
                            <?= lang('App.projects') ?>
                        </h3>
                        <div class="footer-accordion-body">
                            <div class="footer-gallery">
                                <?php
                        foreach (($footerProjects ?? []) as $fp):
                            if (!empty($fp['image'])):
                        ?>
                                <a href="<?= base_url('projects/' . $fp['slug']) ?>" class="footer-gallery-item">
                                    <img src="<?= optimized_url($fp['image']) ?>" alt="<?= esc($fp['title']) ?>"
                                        loading="lazy">
                                    <div class="footer-gallery-overlay"><i class="fas fa-link"></i></div>
                                </a>
                                <?php endif; endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="footer-bottom-bar">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6 text-center text-md-start">
                            <p class="mb-0">&copy; <?= date('Y') ?>
                                <?= esc($settings['site_name'] ?? 'Constructions Innovation') ?>.
                                <?= lang('App.all_rights_reserved') ?>.</p>
                        </div>
                        <div class="col-md-6 text-center text-md-end">
                            <div class="footer-bottom-links">
                                <a href="<?= base_url() ?>"><?= lang('App.home') ?></a>
                                <a href="<?= base_url('projects') ?>"><?= lang('App.projects') ?></a>
                                <a href="<?= base_url('contact') ?>"><?= lang('App.contact') ?></a>
                                <a href="<?= base_url('page/politique-de-confidentialite') ?>"><?= lang('App.privacy_policy') ?></a>
                                <a href="<?= base_url('page/conditions-generales-de-service') ?>"><?= lang('App.terms_of_service') ?></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

    </div><!-- /.ci-page-wrapper -->

    <!-- Bootstrap JS (self-hosted, deferred) -->
    <script src="<?= base_url('assets/website/js/bootstrap.bundle.min.js') ?>" defer></script>
    <?php if (!empty($turnstileSiteKey)): ?>
    <!-- Cloudflare Turnstile -->
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <?php endif; ?>
    <!-- SweetAlert2 (lazy-loaded on form interaction to reduce initial payload) -->
    <script>
    (function(){var l=false;function loadSwal(){if(l)return;l=true;var s=document.createElement('script');s.src='https://cdn.jsdelivr.net/npm/sweetalert2@11';s.onload=function(){document.dispatchEvent(new Event('swal:loaded'));};document.body.appendChild(s);}
    ['newsletter-form','contact-form'].forEach(function(id){var f=document.getElementById(id);if(f){f.addEventListener('focus',loadSwal,{once:true,capture:true});f.addEventListener('pointerdown',loadSwal,{once:true});}});
    setTimeout(loadSwal,5000);})();
    </script>
    <!-- Custom JS (deferred) -->
    <script src="<?= asset_url('assets/website/js/main.js') ?>" defer></script>
    <?= $this->renderSection('scripts') ?>

    <!-- Custom Footer Scripts -->
    <?php if (!empty($settings['footer_scripts'])): ?>
    <?= $settings['footer_scripts'] ?>
    <?php endif; ?>

    <!-- Service Worker Registration -->
    <script>
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('/sw.js?v=<?= ASSET_VERSION ?>').then(function(reg) {
            if (reg.active) {
                reg.active.postMessage({
                    type: 'SET_VERSION',
                    version: '<?= ASSET_VERSION ?>'
                });
            }
            reg.addEventListener('updatefound', function() {
                var newWorker = reg.installing;
                newWorker.addEventListener('statechange', function() {
                    if (newWorker.state === 'activated') {
                        newWorker.postMessage({
                            type: 'SET_VERSION',
                            version: '<?= ASSET_VERSION ?>'
                        });
                    }
                });
            });
        });
    }
    </script>
</body>

</html>