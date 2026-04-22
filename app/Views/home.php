<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?php
// Hero Slider
$heroSliders = json_decode($siteSettings['hero_sliders'] ?? '[]', true);
$sliderInterval = (int) ($siteSettings['slider_interval'] ?? 6000);
if ($sliderInterval < 2000) $sliderInterval = 6000;

// Specific images for each section – use real project photos, not a rotating pool
$images = [
    // Services grid
    'svc_renovation_complete'  => 'uploads/images/Renovation-de-maison.jpg',
    'svc_extension'            => 'uploads/images/EXTENSION-SURELEVATION.webp',
    'svc_energy'               => 'uploads/images/isolation-thermique-exterieure.jpg',
    'svc_interior'             => 'uploads/images/Renovation-integrale-dappartement.jpg',
    'svc_exterior'             => 'uploads/images/Renovation-de-Facade-.jpg',
    'svc_bathroom'             => 'uploads/images/Bathroom-Construction-services.jpg',
    // About section
    'about_main'               => 'uploads/images/maison-rasbnuidb.jpeg',
    'about_accent'             => 'uploads/images/HOme-aa.jpg',
    // Payment section
    'payment'                  => 'uploads/images/renovation-image-1-scaled.jpg',
    // Intervention fields
    'field_structure'          => 'uploads/images/Construction-de-maison.jpg',
    'field_interior'           => 'uploads/images/Decoration-de-chambre-parentale.jpeg',
    'field_finishing'          => 'uploads/images/Carrelage.jpg',
    'field_exterior'           => 'uploads/images/Facade-.jpg',
    // Why choose us
    'why'                      => 'uploads/images/Home-Design-and-Build.jpg',
    // CTA banner
    'cta_banner'               => 'uploads/images/iStock-1456242777-scaled.jpg',
];
?>

<!-- ==================== HERO SECTION ==================== -->
<?php if (!empty($heroSliders) && is_array($heroSliders) && count($heroSliders) > 0): ?>
<section class="ci-hero-slider" aria-label="Hero Slideshow" data-interval="<?= $sliderInterval ?>">
    <div class="ci-hero-slides">
        <?php foreach ($heroSliders as $i => $slide): ?>
        <div class="ci-hero-slide<?= $i === 0 ? ' ci-hero-slide--active' : '' ?>" data-index="<?= $i ?>" role="group" aria-roledescription="slide"
            aria-label="<?= esc($slide['title'] ?? 'Slide ' . ($i + 1)) ?>">
            <?php if (!empty($slide['image'])): ?>
            <?php if ($i === 0): ?>
            <?= picture_tag($slide['image'], esc($slide['title'] ?? ''), ['class' => 'ci-hero-slide__bg', 'fetchpriority' => 'high', 'decoding' => 'async', 'loading' => 'eager', 'width' => '1920', 'height' => '800']) ?>
            <?php else: ?>
            <?= picture_tag($slide['image'], esc($slide['title'] ?? ''), ['class' => 'ci-hero-slide__bg', 'loading' => 'lazy', 'decoding' => 'async', 'width' => '1920', 'height' => '800']) ?>
            <?php endif; ?>
            <?php else: ?>
            <div class="ci-hero-slide__bg ci-hero-slide__bg--placeholder"></div>
            <?php endif; ?>
            <div class="ci-hero-slide__overlay"></div>
            <div class="ci-hero-slide__content">
                <div class="container">
                    <div class="ci-hero-slide__inner">
                        <?php if (!empty($slide['title'])): ?>
                        <div class="ci-hero-slide__accent"></div>
                        <?php if ($i === 0): ?>
                        <h1 class="ci-hero-slide__title"><?= esc($slide['title']) ?></h1>
                        <?php else: ?>
                        <h2 class="ci-hero-slide__title"><?= esc($slide['title']) ?></h2>
                        <?php endif; ?>
                        <?php endif; ?>
                        <?php if (!empty($slide['description'])): ?>
                        <p class="ci-hero-slide__desc"><?= esc($slide['description']) ?></p>
                        <?php endif; ?>
                        <?php if (!empty($slide['button_text']) && !empty($slide['button_url'])): ?>
                        <div class="ci-hero-slide__cta">
                            <a href="<?= esc($slide['button_url']) ?>" class="ci-hero-btn">
                                <span><?= esc($slide['button_text']) ?></span>
                                <i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php if (count($heroSliders) > 1): ?>
    <button class="ci-hero-nav ci-hero-nav--prev" aria-label="Previous slide" type="button"><i
            class="fas fa-chevron-left"></i></button>
    <button class="ci-hero-nav ci-hero-nav--next" aria-label="Next slide" type="button"><i
            class="fas fa-chevron-right"></i></button>
    <div class="ci-hero-dots" role="tablist">
        <?php foreach ($heroSliders as $i => $slide): ?>
        <button class="ci-hero-dot<?= $i === 0 ? ' ci-hero-dot--active' : '' ?>" data-slide="<?= $i ?>" role="tab" aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
            aria-label="Go to slide <?= $i + 1 ?>" type="button"></button>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</section>
<?php else: ?>
<!-- Fallback Hero -->
<section class="hp-hero"
    style="background-image: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('<?= optimized_url($sectionImages[0]) ?>');">
    <div class="container">
        <div class="hp-hero__inner">
            <span class="hp-hero__tagline"><?= lang('App.home_hero_tagline') ?></span>
            <h1 class="hp-hero__title"><?= lang('App.home_hero_subtitle') ?></h1>
            <p class="hp-hero__desc"><?= lang('App.home_hero_desc') ?></p>
            <div class="hp-hero__actions">
                <a href="<?= base_url('contact') ?>"
                    class="btn btn-primary btn-lg px-5 fw-bold"><?= lang('App.home_hero_cta') ?></a>
                <a href="<?= base_url('projects') ?>"
                    class="btn btn-outline-light btn-lg px-4 fw-bold"><?= lang('App.home_learn_more') ?></a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ==================== TRUST BADGES ==================== -->
<section class="hp-trust-bar">
    <div class="container">
        <div class="hp-trust-bar__inner">
            <!-- Trustpilot -->
            <a href="https://fr.trustpilot.com/review/constructions-innovation.com" target="_blank"
                rel="noopener noreferrer" class="hp-trust-card">
                <div class="hp-trust-card__platform">
                    <img src="<?= optimized_url('uploads/images/trustpilot-stars-logo-png-vector-svg-free-download-removebg-preview.png') ?>"
                        alt="Trustpilot" class="hp-trust-card__logo" loading="lazy" width="100" height="36">
                </div>
                <div class="hp-trust-card__rating">
                    <span class="hp-trust-card__score">4.9</span>
                    <span class="hp-trust-card__out-of">/5</span>
                </div>
                <div class="hp-trust-card__stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <div class="hp-trust-card__count">
                    <?= lang('App.home_trustpilot_count') ?>
                </div>
            </a>

            <!-- Divider -->
            <div class="hp-trust-bar__divider"></div>

            <!-- Google -->
            <a href="https://share.google/Y6AqozyUwa7aKTbih" target="_blank" rel="noopener noreferrer"
                class="hp-trust-card">
                <div class="hp-trust-card__platform">
                    <img src="<?= optimized_url('uploads/images/google-logo.webp') ?>" alt="Google Reviews"
                        class="hp-trust-card__logo" loading="lazy" width="100" height="36">
                </div>
                <div class="hp-trust-card__rating">
                    <span class="hp-trust-card__score">4.9</span>
                    <span class="hp-trust-card__out-of">/5</span>
                </div>
                <div class="hp-trust-card__stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <div class="hp-trust-card__count">
                    <?= lang('App.home_google_count') ?>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- ==================== STATS BAR ==================== -->
<section class="hp-stats-bar" id="stats" aria-label="<?= lang('App.home_stats_aria') ?>">
    <div class="container">
        <div class="hp-stats-bar__inner">
            <div class="hp-stat-item">
                <div class="hp-stat-item__icon-wrap">
                    <i class="fas fa-hard-hat" aria-hidden="true"></i>
                </div>
                <div class="hp-stat-item__content">
                    <div class="hp-stat-item__number-wrap">
                        <span class="hp-stat-item__number" data-target="500">0</span>
                        <span class="hp-stat-item__suffix">+</span>
                    </div>
                    <span class="hp-stat-item__label"><?= lang('App.home_stat_projects') ?></span>
                </div>
            </div>
            <div class="hp-stat-item">
                <div class="hp-stat-item__icon-wrap">
                    <i class="fas fa-calendar-check" aria-hidden="true"></i>
                </div>
                <div class="hp-stat-item__content">
                    <div class="hp-stat-item__number-wrap">
                        <span class="hp-stat-item__number" data-target="10">0</span>
                        <span class="hp-stat-item__suffix">+</span>
                    </div>
                    <span class="hp-stat-item__label"><?= lang('App.home_stat_years') ?></span>
                </div>
            </div>
            <div class="hp-stat-item">
                <div class="hp-stat-item__icon-wrap">
                    <i class="fas fa-smile-beam" aria-hidden="true"></i>
                </div>
                <div class="hp-stat-item__content">
                    <div class="hp-stat-item__number-wrap">
                        <span class="hp-stat-item__number" data-target="98">0</span>
                        <span class="hp-stat-item__suffix">%</span>
                    </div>
                    <span class="hp-stat-item__label"><?= lang('App.home_stat_satisfaction') ?></span>
                </div>
            </div>
            <div class="hp-stat-item">
                <div class="hp-stat-item__icon-wrap">
                    <i class="fas fa-star" aria-hidden="true"></i>
                </div>
                <div class="hp-stat-item__content">
                    <div class="hp-stat-item__number-wrap">
                        <span class="hp-stat-item__number" data-target="4">0</span><span class="hp-stat-item__number-decimal">.9</span>
                        <span class="hp-stat-item__suffix"> / 5</span>
                    </div>
                    <span class="hp-stat-item__label"><?= lang('App.home_stat_rating') ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== SERVICES GRID ==================== -->
<section class="hp-services py-5" id="services" aria-label="<?= lang('App.home_services_title') ?>">
    <div class="container">
        <div class="text-center mb-5">
            <span class="hp-section-label"><?= lang('App.home_services_label') ?></span>
            <h2 class="hp-section-title"><?= lang('App.home_services_title') ?></h2>
            <p class="text-muted col-md-8 mx-auto mt-2"><?= lang('App.home_services_subtitle') ?></p>
            <div class="hp-section-divider"></div>
        </div>
        <div class="row g-4">
            <?php
            $services = [
                ['icon' => 'fas fa-home',         'title' => lang('App.home_service_complete'),  'desc' => lang('App.home_service_complete_desc'),  'img' => $images['svc_renovation_complete'], 'slug' => 'renovation-de-maison'],
                ['icon' => 'fas fa-building',      'title' => lang('App.home_service_extension'), 'desc' => lang('App.home_service_extension_desc'), 'img' => $images['svc_extension'],           'slug' => 'construction-dune-veranda'],
                ['icon' => 'fas fa-leaf',          'title' => lang('App.home_service_energy'),    'desc' => lang('App.home_service_energy_desc'),    'img' => $images['svc_energy'],              'slug' => 'isolation-thermique-exterieure'],
                ['icon' => 'fas fa-couch',         'title' => lang('App.home_service_interior'),  'desc' => lang('App.home_service_interior_desc'),  'img' => $images['svc_interior'],            'slug' => 'renovation-dappartement'],
                ['icon' => 'fas fa-paint-roller',  'title' => lang('App.home_service_exterior'),  'desc' => lang('App.home_service_exterior_desc'),  'img' => $images['svc_exterior'],            'slug' => 'ravalement-de-facade'],
                ['icon' => 'fas fa-tools',         'title' => lang('App.home_service_partial'),   'desc' => lang('App.home_service_partial_desc'),   'img' => $images['svc_bathroom'],            'slug' => 'renovation-salle-de-bain'],
            ];
            foreach ($services as $svc):
            ?>
            <div class="col-md-6 col-lg-4">
                <a href="<?= base_url('projects/' . $svc['slug']) ?>" class="hp-service-card-link text-decoration-none" aria-label="<?= esc($svc['title']) ?>">
                    <article class="hp-service-card">
                        <div class="hp-service-card__img"
                            style="background-image: url('<?= optimized_url($svc['img']) ?>');"
                            role="img" aria-label="<?= esc($svc['title']) ?>">
                            <div class="hp-service-card__overlay">
                                <i class="<?= $svc['icon'] ?> hp-service-card__icon" aria-hidden="true"></i>
                            </div>
                        </div>
                        <div class="hp-service-card__body">
                            <h3 class="hp-service-card__title"><?= esc($svc['title']) ?></h3>
                            <p class="hp-service-card__desc"><?= esc($svc['desc']) ?></p>
                        </div>
                    </article>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== ABOUT / COMPANY ==================== -->
<section class="hp-about py-5" id="about" aria-label="<?= lang('App.home_about_title') ?>" itemscope itemtype="https://schema.org/Organization">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="hp-about__image-grid">
                    <div class="hp-about__img-main">
                        <?= picture_tag($images['about_main'], lang('App.home_about_img_main_alt'), ['class' => 'rounded-3 shadow', 'width' => '600', 'height' => '400', 'loading' => 'lazy']) ?>
                    </div>
                    <div class="hp-about__img-accent">
                        <?= picture_tag($images['about_accent'], lang('App.home_about_img_accent_alt'), ['class' => 'rounded-3 shadow', 'width' => '270', 'height' => '180', 'loading' => 'lazy']) ?>
                    </div>
                    <div class="hp-about__experience-badge">
                        <span class="hp-about__exp-number">10+</span>
                        <span class="hp-about__exp-text"><?= lang('App.home_about_years_label') ?></span>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="hp-section-label"><?= lang('App.home_about_subtitle') ?></span>
                <h2 class="hp-section-title text-start mb-3" itemprop="name"><?= lang('App.home_about_title') ?></h2>
                <p class="text-muted mb-4" itemprop="description"><?= lang('App.home_about_desc') ?></p>
                <ul class="hp-feature-list mb-4">
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_about_feat_1') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_about_feat_2') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_about_feat_3') ?></li>
                </ul>
                <a href="<?= base_url('contact') ?>" class="btn btn-primary btn-lg px-4 fw-bold">
                    <?= lang('App.home_about_cta') ?> <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PAYMENT / FINANCING ==================== -->
<section class="hp-payment py-5" id="financing" aria-label="<?= lang('App.home_payment_title') ?>">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 order-lg-2">
                <div class="hp-payment__image">
                    <?= picture_tag($images['payment'], lang('App.home_payment_img_alt'), ['class' => 'rounded-3 shadow w-100', 'width' => '600', 'height' => '400', 'loading' => 'lazy']) ?>
                </div>
            </div>
            <div class="col-lg-6 order-lg-1">
                <span class="hp-section-label"><?= lang('App.home_payment_subtitle') ?></span>
                <h2 class="hp-section-title text-start mb-4"><?= lang('App.home_payment_title') ?></h2>
                <p class="text-muted mb-4"><?= lang('App.home_payment_desc') ?></p>
                <ul class="hp-feature-list">
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_payment_feature_1') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_payment_feature_2') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_payment_feature_3') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_payment_feature_4') ?></li>
                </ul>
                <a href="<?= base_url('contact') ?>" class="btn btn-primary btn-lg px-4 fw-bold mt-3">
                    <?= lang('App.home_hero_cta') ?> <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PROCESS / HOW WE WORK ==================== -->
<section class="hp-process py-5" id="process" aria-label="<?= lang('App.home_process_title') ?>">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="hp-section-title"><?= lang('App.home_process_title') ?></h2>
            <p class="text-muted col-md-8 mx-auto"><?= lang('App.home_process_subtitle') ?></p>
            <div class="hp-section-divider"></div>
        </div>
        <div class="row g-4">
            <?php
            $steps = [
                ['num' => '01', 'icon' => 'fas fa-clipboard-list', 'title' => lang('App.home_process_step1_title'), 'desc' => lang('App.home_process_step1_desc')],
                ['num' => '02', 'icon' => 'fas fa-handshake',      'title' => lang('App.home_process_step2_title'), 'desc' => lang('App.home_process_step2_desc')],
                ['num' => '03', 'icon' => 'fas fa-hard-hat',       'title' => lang('App.home_process_step3_title'), 'desc' => lang('App.home_process_step3_desc')],
            ];
            foreach ($steps as $step):
            ?>
            <div class="col-md-4">
                <div class="hp-process-card">
                    <div class="hp-process-card__number" aria-hidden="true"><?= $step['num'] ?></div>
                    <div class="hp-process-card__icon"><i class="<?= $step['icon'] ?>" aria-hidden="true"></i></div>
                    <h3 class="hp-process-card__title"><?= esc($step['title']) ?></h3>
                    <p class="hp-process-card__desc"><?= esc($step['desc']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== FIELDS OF INTERVENTION ==================== -->
<section class="hp-fields py-5" id="fields" aria-label="<?= lang('App.home_fields_title') ?>">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="hp-section-title"><?= lang('App.home_fields_title') ?></h2>
            <p class="text-muted col-md-8 mx-auto"><?= lang('App.home_fields_subtitle') ?></p>
            <div class="hp-section-divider"></div>
        </div>
        <div class="row g-4">
            <?php
            $fields = [
                ['icon' => 'fas fa-drafting-compass', 'title' => lang('App.home_field_structure'), 'desc' => lang('App.home_field_structure_desc'), 'img' => $images['field_structure'], 'slug' => 'construction-de-maison'],
                ['icon' => 'fas fa-couch',             'title' => lang('App.home_field_interior'),  'desc' => lang('App.home_field_interior_desc'),  'img' => $images['field_interior'],  'slug' => 'renovation-dappartement'],
                ['icon' => 'fas fa-paint-roller',      'title' => lang('App.home_field_finishing'), 'desc' => lang('App.home_field_finishing_desc'), 'img' => $images['field_finishing'], 'slug' => 'peinture-interieure'],
                ['icon' => 'fas fa-house-damage',      'title' => lang('App.home_field_exterior'),  'desc' => lang('App.home_field_exterior_desc'),  'img' => $images['field_exterior'],  'slug' => 'ravalement-de-facade'],
            ];
            foreach ($fields as $field):
            ?>
            <div class="col-md-6">
                <a href="<?= base_url('projects/' . $field['slug']) ?>" class="hp-field-card-link text-decoration-none" aria-label="<?= esc($field['title']) ?>">
                    <article class="hp-field-card">
                        <div class="hp-field-card__img"
                            style="background-image: url('<?= optimized_url($field['img']) ?>');"
                            role="img" aria-label="<?= esc($field['title']) ?>">
                            <div class="hp-field-card__overlay"></div>
                        </div>
                        <div class="hp-field-card__content">
                            <div class="hp-field-card__icon"><i class="<?= $field['icon'] ?>" aria-hidden="true"></i></div>
                            <h3 class="hp-field-card__title"><?= esc($field['title']) ?></h3>
                            <p class="hp-field-card__desc"><?= esc($field['desc']) ?></p>
                        </div>
                    </article>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ==================== WHY CHOOSE US ==================== -->
<section class="hp-why py-5" id="why-us" aria-label="<?= lang('App.home_why_title') ?>">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hp-section-label"><?= lang('App.home_why_subtitle') ?></span>
                <h2 class="hp-section-title text-start mb-4"><?= lang('App.home_why_title') ?></h2>
                <p class="text-muted mb-4"><?= lang('App.home_why_desc') ?></p>
                <ul class="hp-feature-list hp-feature-list--lg">
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_why_feature_1') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_why_feature_2') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_why_feature_3') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_why_feature_4') ?></li>
                    <li><i class="fas fa-check-circle text-primary" aria-hidden="true"></i> <?= lang('App.home_why_feature_5') ?></li>
                </ul>
            </div>
            <div class="col-lg-6">
                <?= picture_tag($images['why'], lang('App.home_why_img_alt'), ['class' => 'rounded-3 shadow w-100', 'width' => '600', 'height' => '400', 'loading' => 'lazy']) ?>
            </div>
        </div>
    </div>
</section>

<!-- ==================== CTA BANNER ==================== -->
<section class="hp-cta-banner" id="get-quote" aria-label="<?= lang('App.home_confidence_title') ?>"
    style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?= optimized_url($images['cta_banner']) ?>');">
    <div class="container text-center">
        <h2 class="text-white fw-bold display-6 mb-3"><?= lang('App.home_confidence_title') ?></h2>
        <p class="text-white-50 col-md-8 mx-auto mb-4"><?= lang('App.home_confidence_desc') ?></p>
        <a href="<?= base_url('contact') ?>"
            class="btn btn-primary btn-lg px-5 fw-bold"><?= lang('App.home_get_quote') ?> <i
                class="fas fa-arrow-right ms-2" aria-hidden="true"></i></a>
    </div>
</section>

<!-- ==================== FAQ ==================== -->
<section class="hp-faq py-5 bg-light" id="faq" aria-label="<?= lang('App.home_faq_title') ?>">
    <div class="container">
        <div class="row g-5 align-items-start">
            <div class="col-lg-4">
                <span class="hp-section-label"><?= lang('App.home_faq_label') ?></span>
                <h2 class="hp-section-title text-start mt-1 mb-3"><?= lang('App.home_faq_title') ?></h2>
                <p class="text-muted"><?= lang('App.home_faq_desc') ?></p>
                <a href="<?= base_url('contact') ?>" class="btn btn-primary px-4 fw-bold mt-2">
                    <?= lang('App.home_hero_cta') ?> <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                </a>
            </div>
            <div class="col-lg-8">
                <div class="accordion hp-faq__accordion" id="faqAccordion">
                    <?php
                    $faqs = [
                        ['q' => lang('App.home_faq_q1'), 'a' => lang('App.home_faq_a1')],
                        ['q' => lang('App.home_faq_q2'), 'a' => lang('App.home_faq_a2')],
                        ['q' => lang('App.home_faq_q3'), 'a' => lang('App.home_faq_a3')],
                        ['q' => lang('App.home_faq_q4'), 'a' => lang('App.home_faq_a4')],
                        ['q' => lang('App.home_faq_q5'), 'a' => lang('App.home_faq_a5')],
                    ];
                    foreach ($faqs as $idx => $faq):
                        $faqId = 'faq' . ($idx + 1);
                    ?>
                    <div class="accordion-item border-0 mb-3 rounded-3 shadow-sm overflow-hidden">
                        <h3 class="accordion-header" id="heading<?= $faqId ?>">
                            <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?> fw-semibold"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#<?= $faqId ?>"
                                aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>"
                                aria-controls="<?= $faqId ?>">
                                <?= esc($faq['q']) ?>
                            </button>
                        </h3>
                        <div id="<?= $faqId ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>"
                            aria-labelledby="heading<?= $faqId ?>"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted">
                                <?= esc($faq['a']) ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== LATEST PROJECTS ==================== -->
<section class="hp-projects py-5 bg-white" id="latest-projects" aria-label="<?= lang('App.home_latest_projects') ?>">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="hp-section-title"><?= lang('App.home_latest_projects') ?></h2>
            <div class="hp-section-divider"></div>
        </div>
        <div class="row g-4">
            <?php if (empty($latest_projects)): ?>
            <div class="col-12 text-center text-muted"><?= lang('App.no_projects_found') ?></div>
            <?php else: ?>
            <?php foreach ($latest_projects as $project): ?>
            <div class="col-md-4">
                <div class="hp-project-card">
                    <div class="hp-project-card__img">
                        <?php if (!empty($project['image'])): ?>
                        <?= picture_tag($project['image'], esc($project['title']), ['width' => '400', 'height' => '250']) ?>
                        <?php else: ?>
                        <div class="hp-project-card__placeholder"><i class="fas fa-hammer fa-3x"></i></div>
                        <?php endif; ?>
                        <div class="hp-project-card__hover">
                            <a href="<?= base_url('projects/' . $project['slug']) ?>"
                                class="btn btn-light btn-sm fw-bold"><?= lang('App.home_view_project') ?></a>
                        </div>
                    </div>
                    <div class="hp-project-card__body">
                        <h3 class="fw-bold fs-5">
                            <a href="<?= base_url('projects/' . $project['slug']) ?>"
                                class="text-decoration-none text-dark"><?= esc($project['title']) ?></a>
                        </h3>
                        <p class="text-muted small mb-0"><?= word_limiter(strip_tags($project['content']), 18) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= base_url('projects') ?>"
                class="btn btn-outline-dark px-4 fw-bold"><?= lang('App.home_view_all_projects') ?></a>
        </div>
    </div>
</section>

<!-- ==================== LATEST NEWS ==================== -->
<section class="hp-news py-5" id="latest-news" aria-label="<?= lang('App.home_latest_news') ?>">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="hp-section-title"><?= lang('App.home_latest_news') ?></h2>
            <div class="hp-section-divider"></div>
        </div>
        <div class="row g-4">
            <?php if (empty($latest_posts)): ?>
            <div class="col-12 text-center text-muted"><?= lang('App.no_posts_found') ?></div>
            <?php else: ?>
            <?php foreach ($latest_posts as $post): ?>
            <div class="col-md-4">
                <div class="hp-news-card">
                    <div class="hp-news-card__img">
                        <?php if (!empty($post['image'])): ?>
                        <?= picture_tag($post['image'], esc($post['title']), ['width' => '400', 'height' => '200']) ?>
                        <?php else: ?>
                        <div class="hp-news-card__placeholder"><i class="fas fa-newspaper fa-3x"></i></div>
                        <?php endif; ?>
                    </div>
                    <div class="hp-news-card__body">
                        <span class="hp-news-card__date">
                            <i class="far fa-calendar-alt me-1"></i>
                            <?= date('M d, Y', strtotime($post['created_at'])) ?>
                        </span>
                        <h3 class="fw-bold fs-5 mt-2">
                            <a href="<?= base_url('posts/' . $post['slug']) ?>"
                                class="text-decoration-none text-dark"><?= esc($post['title']) ?></a>
                        </h3>
                        <p class="text-muted small"><?= word_limiter(strip_tags($post['content']), 15) ?></p>
                        <a href="<?= base_url('posts/' . $post['slug']) ?>" class="hp-news-card__link">
                            <?= lang('App.home_read_more') ?> <i class="fas fa-arrow-right small ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?= base_url('posts') ?>"
                class="btn btn-outline-dark px-4 fw-bold"><?= lang('App.home_read_blog') ?></a>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
/* Critical above-fold homepage styles (trust bar + stats) to prevent CLS */
.hp-section-label{display:inline-block;color:#9c3c00;font-weight:700;text-transform:uppercase;font-size:.85rem;letter-spacing:2px;margin-bottom:.5rem}
.hp-section-title{font-weight:800;text-transform:uppercase;font-size:2rem;color:#1a1a2e;letter-spacing:.5px}
.hp-section-divider{width:60px;height:4px;background:var(--ci-primary,#ff6600);margin:1rem auto 0;border-radius:2px}
.hp-trust-bar{background:linear-gradient(135deg,#1a1a2e 0%,#16213e 50%,#0f3460 100%);padding:2.5rem 0;position:relative;overflow:hidden}
.hp-trust-bar::before{content:'';position:absolute;top:0;left:0;right:0;bottom:0;background:url("data:image/svg+xml,%3Csvg width='40' height='40' xmlns='http://www.w3.org/2000/svg'%3E%3Ccircle cx='1' cy='1' r='1' fill='rgba(255,255,255,0.025)'/%3E%3C/svg%3E") repeat;pointer-events:none}
.hp-trust-bar__inner{display:flex;justify-content:center;align-items:center;gap:3rem;flex-wrap:wrap;position:relative;z-index:1}
.hp-trust-bar__divider{width:1px;height:80px;background:linear-gradient(to bottom,transparent,rgba(255,255,255,.2),transparent)}
.hp-trust-card{display:flex;flex-direction:column;align-items:center;gap:.6rem;text-decoration:none;color:#fff;padding:1.5rem 2.5rem;border-radius:16px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.08);min-width:220px;text-align:center}
.hp-trust-card__platform{margin-bottom:.25rem}
.hp-trust-card__logo{height:32px;width:auto;object-fit:contain}
.hp-trust-card__rating{display:flex;align-items:baseline;gap:2px;line-height:1}
.hp-trust-card__score{font-size:2.2rem;font-weight:800;color:#fff;letter-spacing:-1px}
.hp-trust-card__out-of{font-size:1rem;font-weight:600;color:rgba(255,255,255,.5)}
.hp-trust-card__stars{display:flex;gap:3px;font-size:.9rem;color:#ffc107}
.hp-trust-card__count{font-size:.8rem;color:rgba(255,255,255,.55);font-weight:500;letter-spacing:.03em}
.hp-stats-bar{background:linear-gradient(135deg,#1a1a2e 0%,#16213e 100%);padding:3.5rem 0;position:relative;overflow:hidden}
.hp-stats-bar::before{content:'';position:absolute;top:0;left:0;right:0;bottom:0;background:radial-gradient(circle at 20% 50%,rgba(255,102,0,.08) 0%,transparent 50%),radial-gradient(circle at 80% 50%,rgba(255,102,0,.05) 0%,transparent 50%);pointer-events:none}
.hp-stats-bar__inner{display:grid;grid-template-columns:repeat(4,1fr);gap:2rem;position:relative;z-index:1}
.hp-stat-item{display:flex;align-items:center;gap:1rem;padding:1.25rem 1.5rem;background:rgba(255,255,255,.05);border-radius:12px;border:1px solid rgba(255,255,255,.08)}
.hp-stat-item__icon-wrap{width:52px;height:52px;border-radius:12px;background:linear-gradient(135deg,var(--ci-primary,#ff6600),#ff8533);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.hp-stat-item__icon-wrap i{font-size:1.25rem;color:#fff}
.hp-stat-item__content{display:flex;flex-direction:column}
.hp-stat-item__number-wrap{display:flex;align-items:baseline;line-height:1}
.hp-stat-item__number{font-size:2.2rem;font-weight:900;color:#fff;line-height:1;letter-spacing:-1px}
.hp-stat-item__number-decimal{font-size:2.2rem;font-weight:900;color:#fff;line-height:1}
.hp-stat-item__suffix{font-size:1.1rem;font-weight:700;color:var(--ci-primary,#ff6600);margin-left:2px;line-height:1.4}
.hp-stat-item__label{font-size:.75rem;font-weight:600;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.55);margin-top:.25rem}
@media(max-width:992px){.hp-stats-bar__inner{grid-template-columns:repeat(2,1fr);gap:1rem}}
@media(max-width:576px){.hp-stats-bar{padding:2rem 0}.hp-stats-bar__inner{grid-template-columns:1fr;gap:.75rem}.hp-stat-item{padding:1rem 1.25rem}.hp-stat-item__number,.hp-stat-item__number-decimal{font-size:1.8rem}.hp-stat-item__icon-wrap{width:44px;height:44px}.hp-stat-item__icon-wrap i{font-size:1.1rem}}
</style>
<link href="<?= asset_url('assets/website/css/homepage.css') ?>" rel="stylesheet"
    media="print" onload="this.media='all'">
<noscript><link href="<?= asset_url('assets/website/css/homepage.css') ?>" rel="stylesheet"></noscript>
<?= $this->endSection() ?>

<?= $this->section('preload') ?>
<?php
// Preload the first hero slide image for faster LCP (responsive)
$_heroSliders = json_decode($siteSettings['hero_sliders'] ?? '[]', true);
if (!empty($_heroSliders[0]['image'])):
    $_heroImg = $_heroSliders[0]['image'];
    $_optimizer = new \App\Libraries\ImageOptimizer();
    $_responsiveWidths = [400, 800, 1200, 1920];
    $_avifSrcset = [];
    $_sourceFull = rtrim(FCPATH, '/') . '/' . ltrim($_heroImg, '/');
    $_sourceWidth = 0;
    if (is_file($_sourceFull)) {
        $_imgSize = @getimagesize($_sourceFull);
        if ($_imgSize !== false) $_sourceWidth = $_imgSize[0];
    }
    // Build responsive AVIF srcset for preload
    if ($_sourceWidth > 0) {
        foreach ($_responsiveWidths as $_w) {
            if ($_w > $_sourceWidth) break;
            $_resized = $_optimizer->getResizedPath($_heroImg, $_w);
            if ($_resized) {
                $_avifResized = $_optimizer->toAvif($_resized);
                if ($_avifResized) {
                    $_avifSrcset[] = esc(base_url($_avifResized)) . ' ' . $_w . 'w';
                }
            }
        }
    }
    if (!empty($_avifSrcset)): ?>
<link rel="preload" as="image"
    imagesrcset="<?= implode(', ', $_avifSrcset) ?>"
    imagesizes="100vw"
    type="image/avif" fetchpriority="high">
<?php else:
    // Fallback: single image preload
    $_avifPath = $_optimizer->toAvif($_heroImg);
    $_webpPath = $_optimizer->toWebP($_heroImg);
    if ($_avifPath): ?>
<link rel="preload" as="image" href="<?= base_url($_avifPath) ?>" type="image/avif" fetchpriority="high">
<?php elseif ($_webpPath): ?>
<link rel="preload" as="image" href="<?= base_url($_webpPath) ?>" type="image/webp" fetchpriority="high">
<?php else: ?>
<link rel="preload" as="image" href="<?= base_url($_heroImg) ?>" fetchpriority="high">
<?php endif; endif; endif; ?>
<?= $this->endSection() ?>

<?= $this->section('ldJson') ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "HomeAndConstructionBusiness",
    "name": "<?= esc($siteSettings['org_name'] ?? $siteSettings['site_name'] ?? '') ?>",
    "url": "<?= base_url() ?>",
    "logo": "<?= !empty($siteSettings['org_logo']) ? base_url($siteSettings['org_logo']) : (!empty($siteSettings['site_logo']) ? base_url($siteSettings['site_logo']) : '') ?>",
    "image": "<?= !empty($siteSettings['og_image']) ? base_url($siteSettings['og_image']) : '' ?>",
    "description": "<?= esc($siteSettings['meta_description'] ?? '') ?>",
    "telephone": "<?= esc($siteSettings['site_phone'] ?? '') ?>",
    "email": "<?= esc($siteSettings['site_email'] ?? '') ?>",
    <?php if (!empty($siteSettings['site_address'])): ?>"address": {
        "@type": "PostalAddress",
        "streetAddress": "<?= esc($siteSettings['site_address'] ?? '') ?>",
        "addressCountry": "FR"
    },<?php endif; ?>
    "areaServed": [
        {"@type": "City", "name": "Paris"},
        {"@type": "Country", "name": "France"}
    ],
    "priceRange": "$$",
    "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "4.9",
        "reviewCount": "200",
        "bestRating": "5",
        "worstRating": "1"
    },
    <?php
    $_sameAs = array_values(array_filter([
        $siteSettings['facebook_url'] ?? '',
        $siteSettings['twitter_url'] ?? '',
        $siteSettings['instagram_url'] ?? '',
        $siteSettings['linkedin_url'] ?? '',
    ]));
    if (!empty($_sameAs)): ?>
    "sameAs": <?= json_encode($_sameAs, JSON_UNESCAPED_SLASHES) ?>,
    <?php endif; ?>
    <?php if (!empty($siteSettings['site_phone'])): ?>
    "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "<?= esc($siteSettings['site_phone']) ?>",
        "contactType": "Customer Support"
    },
    <?php endif; ?>
    "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Renovation Services",
        "itemListElement": [
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "<?= esc(lang('App.home_service_complete')) ?>"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "<?= esc(lang('App.home_service_extension')) ?>"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "<?= esc(lang('App.home_service_energy')) ?>"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "<?= esc(lang('App.home_service_interior')) ?>"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "<?= esc(lang('App.home_service_exterior')) ?>"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "<?= esc(lang('App.home_service_partial')) ?>"}}
        ]
    },
    "@id": "<?= base_url() ?>#localbusiness"
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "<?= esc(lang('App.home_faq_q1')) ?>",
            "acceptedAnswer": {"@type": "Answer", "text": "<?= esc(lang('App.home_faq_a1')) ?>"}
        },
        {
            "@type": "Question",
            "name": "<?= esc(lang('App.home_faq_q2')) ?>",
            "acceptedAnswer": {"@type": "Answer", "text": "<?= esc(lang('App.home_faq_a2')) ?>"}
        },
        {
            "@type": "Question",
            "name": "<?= esc(lang('App.home_faq_q3')) ?>",
            "acceptedAnswer": {"@type": "Answer", "text": "<?= esc(lang('App.home_faq_a3')) ?>"}
        },
        {
            "@type": "Question",
            "name": "<?= esc(lang('App.home_faq_q4')) ?>",
            "acceptedAnswer": {"@type": "Answer", "text": "<?= esc(lang('App.home_faq_a4')) ?>"}
        },
        {
            "@type": "Question",
            "name": "<?= esc(lang('App.home_faq_q5')) ?>",
            "acceptedAnswer": {"@type": "Answer", "text": "<?= esc(lang('App.home_faq_a5')) ?>"}
        }
    ]
}
</script>
<?= $this->endSection() ?>