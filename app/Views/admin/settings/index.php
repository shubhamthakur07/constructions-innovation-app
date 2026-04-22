<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.website_settings') ?></h4>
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

    <form action="<?= url_to('App\Controllers\Admin\Settings::update') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="row g-4">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 col-md-4">
                <div class="card shadow-sm border-0 rounded-3 position-sticky" style="top: 1rem;">
                    <div class="card-body p-2">
                        <div class="nav flex-column nav-pills gap-1" id="settingsTab" role="tablist">
                            <button class="nav-link active text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="general-tab" data-bs-toggle="tab"
                                data-bs-target="#general" type="button" role="tab">
                                <i class="fas fa-sliders-h fa-fw"></i>
                                <span><?= lang('App.general') ?></span>
                            </button>
                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="seo-tab" data-bs-toggle="tab" data-bs-target="#seo"
                                type="button" role="tab">
                                <i class="fas fa-search fa-fw"></i>
                                <span><?= lang('App.seo_metadata') ?></span>
                            </button>
                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="pwa-tab" data-bs-toggle="tab" data-bs-target="#pwa"
                                type="button" role="tab">
                                <i class="fas fa-mobile-alt fa-fw"></i>
                                <span><?= lang('App.pwa_app') ?></span>
                            </button>
                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="appearance-tab" data-bs-toggle="tab"
                                data-bs-target="#appearance" type="button" role="tab">
                                <i class="fas fa-paint-brush fa-fw"></i>
                                <span><?= lang('App.appearance') ?></span>
                            </button>
                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="social-tab" data-bs-toggle="tab" data-bs-target="#social"
                                type="button" role="tab">
                                <i class="fas fa-share-alt fa-fw"></i>
                                <span><?= lang('App.social') ?></span>
                            </button>
                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="code-tab" data-bs-toggle="tab" data-bs-target="#code"
                                type="button" role="tab">
                                <i class="fas fa-code fa-fw"></i>
                                <span><?= lang('App.custom_code') ?></span>
                            </button>

                            <hr class="my-1 opacity-10">

                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="location-tab" data-bs-toggle="tab"
                                data-bs-target="#location" type="button" role="tab">
                                <i class="fas fa-map-marker-alt fa-fw"></i>
                                <span><?= lang('App.location_settings') ?></span>
                            </button>
                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="sliders-tab" data-bs-toggle="tab"
                                data-bs-target="#sliders" type="button" role="tab">
                                <i class="fas fa-images fa-fw"></i>
                                <span><?= lang('App.hero_sliders') ?></span>
                            </button>

                            <hr class="my-1 opacity-10">

                            <button class="nav-link text-start px-3 py-2 rounded-2 d-flex align-items-center gap-2" id="utilities-tab" data-bs-toggle="tab"
                                data-bs-target="#utilities" type="button" role="tab">
                                <i class="fas fa-tools fa-fw"></i>
                                <span><?= lang('App.utilities') ?></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab Content -->
            <div class="col-lg-9 col-md-8">
            <div class="card shadow-sm border-0 rounded-3 mb-4">
            <div class="card-body p-4">
                <div class="tab-content" id="settingsTabContent">

                    <!-- Tab: General -->
                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                        <h5 class="fw-bold mb-4 text-primary"><?= lang('App.general_info') ?></h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.site_name') ?></label>
                                <input type="text" class="form-control form-control-lg" name="site_name"
                                    value="<?= esc($settings['site_name'] ?? '') ?>"
                                    placeholder="e.g. Constructions Innovation">
                            </div>
                            <div class="col-md-6">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.site_email') ?></label>
                                <input type="email" class="form-control form-control-lg" name="site_email"
                                    value="<?= esc($settings['site_email'] ?? '') ?>" placeholder="admin@example.com">
                                <div class="form-text"><?= lang('App.site_email_desc') ?></div>
                            </div>
                            <div class="col-md-6">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.site_phone') ?></label>
                                <input type="text" class="form-control form-control-lg" name="site_phone"
                                    value="<?= esc($settings['site_phone'] ?? '') ?>" placeholder="+1 234 567 890">
                            </div>
                            <div class="col-md-6">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.site_address') ?></label>
                                <input type="text" class="form-control form-control-lg" name="site_address"
                                    value="<?= esc($settings['site_address'] ?? '') ?>"
                                    placeholder="123 Main St, City, Country">
                            </div>
                            <div class="col-12">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.footer_text') ?></label>
                                <textarea class="form-control" name="footer_text" rows="2"
                                    placeholder="© 2026 Constructions Innovation. All rights reserved."><?= esc($settings['footer_text'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: SEO -->
                    <div class="tab-pane fade" id="seo" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <h5 class="fw-bold mb-4 text-primary"><?= lang('App.global_meta_tags') ?></h5>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.meta_description') ?></label>
                                    <textarea class="form-control" name="meta_description"
                                        rows="3"><?= esc($settings['meta_description'] ?? '') ?></textarea>
                                    <div class="form-text"><?= lang('App.meta_desc_help') ?>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.meta_keywords') ?></label>
                                    <input type="text" class="form-control" name="meta_keywords"
                                        value="<?= esc($settings['meta_keywords'] ?? '') ?>"
                                        placeholder="construction, innovation, building">
                                    <div class="form-text"><?= lang('App.meta_keys_help') ?></div>
                                </div>

                                <h6 class="fw-bold mt-4 mb-3 text-dark"><?= lang('App.open_graph_section') ?></h6>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.global_og_image') ?></label>
                                    <input class="form-control" type="file" name="og_image" accept="image/*">
                                    <?php if (!empty($settings['og_image'])): ?>
                                    <div class="mt-2 p-1 border rounded d-inline-block bg-light">
                                        <img src="<?= base_url($settings['og_image']) ?>" height="60" alt="OG Image">
                                    </div>
                                    <?php endif; ?>
                                    <div class="form-text"><?= lang('App.og_image_help') ?></div>
                                </div>
                            </div>
                            <div class="col-lg-6 border-start-lg">
                                <h5 class="fw-bold mb-4 text-primary"><?= lang('App.structured_data') ?></h5>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.organization_name') ?></label>
                                    <input type="text" class="form-control" name="org_name"
                                        value="<?= esc($settings['org_name'] ?? '') ?>"
                                        placeholder="Constructions Innovation Ltd.">
                                </div>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.organization_logo') ?></label>
                                    <input class="form-control" type="file" name="org_logo" accept="image/*">
                                    <?php if (!empty($settings['org_logo'])): ?>
                                    <div class="mt-2 p-1 border rounded d-inline-block bg-light">
                                        <img src="<?= base_url($settings['org_logo']) ?>" height="40" alt="Org Logo">
                                    </div>
                                    <?php endif; ?>
                                    <div class="form-text"><?= lang('App.org_logo_help') ?></div>
                                </div>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.contact_point') ?></label>
                                    <input type="text" class="form-control" name="org_contact"
                                        value="<?= esc($settings['org_contact'] ?? '') ?>"
                                        placeholder="+1-800-555-0199">
                                </div>

                                <h6 class="fw-bold mt-4 mb-3 text-dark">Utilities</h6>
                                <div class="d-grid">
                                    <button type="button" class="btn btn-outline-success" onclick="regenerateContent()">
                                        <i class="fas fa-sync-alt me-2"></i>Regenerate SEO Metadata Contents
                                    </button>
                                </div>
                                <script>
                                function regenerateContent() {
                                    if (confirm('Are you sure you want to regenerate sitemap.xml and llms.txt?')) {
                                        // Create a form to post to the regeneration route
                                        let form = document.createElement('form');
                                        form.method = 'POST';
                                        form.action =
                                            '<?= url_to('App\Controllers\Admin\Settings::regenerateContent') ?>';

                                        // Add CSRF
                                        let csrfInput = document.createElement('input');
                                        csrfInput.type = 'hidden';
                                        csrfInput.name = '<?= csrf_token() ?>';
                                        csrfInput.value = '<?= csrf_hash() ?>';
                                        form.appendChild(csrfInput);

                                        document.body.appendChild(form);
                                        form.submit();
                                    }
                                }
                                </script>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: PWA -->
                    <div class="tab-pane fade" id="pwa" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <h5 class="fw-bold mb-4 text-primary"><?= lang('App.manifest_settings') ?></h5>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.short_name') ?></label>
                                    <input type="text" class="form-control" name="app_short_name"
                                        value="<?= esc($settings['app_short_name'] ?? '') ?>"
                                        placeholder="Constructions">
                                </div>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.full_app_name') ?></label>
                                    <input type="text" class="form-control" name="app_name"
                                        value="<?= esc($settings['app_name'] ?? '') ?>"
                                        placeholder="Constructions Innovation App">
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-3">
                                        <label
                                            class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.theme_color') ?></label>
                                        <input type="color" class="form-control form-control-color w-100"
                                            name="theme_color"
                                            value="<?= esc($settings['theme_color'] ?? '#ff6600') ?>">
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label
                                            class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.bg_color') ?></label>
                                        <input type="color" class="form-control form-control-color w-100"
                                            name="background_color"
                                            value="<?= esc($settings['background_color'] ?? '#ffffff') ?>">
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.display_mode') ?></label>
                                    <select class="form-select" name="display_mode">
                                        <option value="standalone"
                                            <?= ($settings['display_mode'] ?? '') == 'standalone' ? 'selected' : '' ?>>
                                            <?= lang('App.display_mode_standalone') ?></option>
                                        <option value="minimal-ui"
                                            <?= ($settings['display_mode'] ?? '') == 'minimal-ui' ? 'selected' : '' ?>>
                                            <?= lang('App.display_mode_minimal') ?></option>
                                        <option value="browser"
                                            <?= ($settings['display_mode'] ?? '') == 'browser' ? 'selected' : '' ?>>
                                            <?= lang('App.display_mode_browser') ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 border-start-lg">
                                <h5 class="fw-bold mb-4 text-primary"><?= lang('App.app_icons') ?></h5>
                                <div class="mb-4">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.icon_192') ?></label>
                                    <input class="form-control" type="file" name="pwa_icon_192" accept="image/*">
                                    <?php if (!empty($settings['pwa_icon_192'])): ?>
                                    <div class="mt-2 p-1 border rounded d-inline-block bg-light">
                                        <img src="<?= base_url($settings['pwa_icon_192']) ?>" width="64" height="64"
                                            alt="Icon 192">
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-4">
                                    <label
                                        class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.icon_512') ?></label>
                                    <input class="form-control" type="file" name="pwa_icon_512" accept="image/*">
                                    <?php if (!empty($settings['pwa_icon_512'])): ?>
                                    <div class="mt-2 p-1 border rounded d-inline-block bg-light">
                                        <img src="<?= base_url($settings['pwa_icon_512']) ?>" width="64" height="64"
                                            alt="Icon 512">
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: Appearance -->
                    <div class="tab-pane fade" id="appearance" role="tabpanel">
                        <h5 class="fw-bold mb-4 text-primary"><?= lang('App.visual_identity') ?></h5>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.main_logo') ?></label>
                                <input class="form-control" type="file" name="site_logo" accept="image/*">
                                <?php if (!empty($settings['site_logo'])): ?>
                                <div class="mt-3 p-3 border border-2 border-dashed rounded bg-light text-center">
                                    <img src="<?= base_url($settings['site_logo']) ?>" class="img-fluid"
                                        style="max-height: 80px;" alt="Site Logo">
                                </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.favicon') ?></label>
                                <input class="form-control" type="file" name="site_favicon" accept="image/*">
                                <?php if (!empty($settings['site_favicon'])): ?>
                                <div class="mt-3 p-3 border border-2 border-dashed rounded bg-light text-center">
                                    <img src="<?= base_url($settings['site_favicon']) ?>" width="32" height="32"
                                        alt="Favicon">
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: Social -->
                    <div class="tab-pane fade" id="social" role="tabpanel">
                        <h5 class="fw-bold mb-4 text-primary"><?= lang('App.social_profiles') ?></h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted"><i
                                        class="fab fa-facebook text-primary me-2"></i><?= lang('App.facebook_url') ?></label>
                                <input type="url" class="form-control" name="facebook_url"
                                    value="<?= esc($settings['facebook_url'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted"><i
                                        class="fab fa-twitter text-info me-2"></i><?= lang('App.twitter_url') ?></label>
                                <input type="url" class="form-control" name="twitter_url"
                                    value="<?= esc($settings['twitter_url'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted"><i
                                        class="fab fa-instagram text-danger me-2"></i><?= lang('App.instagram_url') ?></label>
                                <input type="url" class="form-control" name="instagram_url"
                                    value="<?= esc($settings['instagram_url'] ?? '') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-muted"><i
                                        class="fab fa-linkedin text-primary me-2"></i><?= lang('App.linkedin_url') ?></label>
                                <input type="url" class="form-control" name="linkedin_url"
                                    value="<?= esc($settings['linkedin_url'] ?? '') ?>">
                            </div>
                        </div>

                        <h6 class="fw-bold mt-5 mb-3 text-dark"><?= lang('App.custom_social_links') ?></h6>

                        <div id="custom-social-links-container">
                            <?php
                            $customLinks = json_decode($settings['custom_social_links'] ?? '[]', true);

                            // Check if empty and show message
                            if (empty($customLinks) || !is_array($customLinks)) {
                                echo '<div id="no-social-links-msg" class="alert alert-light border-dashed text-center text-muted py-4 mb-3">
                                        <i class="fas fa-link fa-2x mb-2 opacity-50"></i><br>
                                        ' . lang('App.no_custom_links') . '
                                      </div>';
                            }

                            if (is_array($customLinks)) {
                                foreach ($customLinks as $link) {
                                    ?>
                            <div class="row mb-2 social-row">
                                <div class="col-md-4">
                                    <input type="text" class="form-control" name="custom_social_platform[]"
                                        placeholder="<?= lang('App.platform_name') ?>"
                                        value="<?= esc($link['platform'] ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="url" class="form-control" name="custom_social_url[]"
                                        placeholder="https://example.com" value="<?= esc($link['url'] ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control" name="custom_social_icon[]"
                                        placeholder="<?= lang('App.icon_class') ?> (e.g. fab fa-tiktok)"
                                        value="<?= esc($link['icon'] ?? '') ?>">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-social-row"><i
                                            class="fas fa-trash"></i></button>
                                </div>
                            </div>
                            <?php
                                }
                            }
                            ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="add-social-row">
                            <i class="fas fa-plus me-1"></i> <?= lang('App.add_another_link') ?>
                        </button>
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const container = document.getElementById('custom-social-links-container');
                            const addButton = document.getElementById('add-social-row');

                            addButton.addEventListener('click', function() {
                                // Remove empty message if it exists
                                const emptyMsg = document.getElementById('no-social-links-msg');
                                if (emptyMsg) {
                                    emptyMsg.remove();
                                }

                                const div = document.createElement('div');
                                div.className = 'row mb-2 social-row';
                                div.innerHTML = `
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" name="custom_social_platform[]" placeholder="<?= lang('App.platform_name') ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <input type="url" class="form-control" name="custom_social_url[]" placeholder="https://example.com">
                                            </div>
                                            <div class="col-md-3">
                                                <input type="text" class="form-control" name="custom_social_icon[]" placeholder="<?= lang('App.icon_class') ?> (e.g. fab fa-tiktok)">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger btn-sm remove-social-row"><i class="fas fa-trash"></i></button>
                                            </div>
                                        `;
                                container.appendChild(div);
                            });

                            container.addEventListener('click', function(e) {
                                if (e.target.closest('.remove-social-row')) {
                                    e.target.closest('.social-row').remove();
                                }
                            });
                        });
                        </script>
                    </div>

                    <!-- Tab: Custom Code -->
                    <div class="tab-pane fade" id="code" role="tabpanel">
                        <div class="mb-3">
                            <label class="form-label"><?= lang('App.header_scripts') ?></label>
                            <textarea class="form-control font-monospace" name="header_scripts"
                                rows="6"><?= esc($settings['header_scripts'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><?= lang('App.footer_scripts') ?></label>
                            <textarea class="form-control font-monospace" name="footer_scripts"
                                rows="6"><?= esc($settings['footer_scripts'] ?? '') ?></textarea>
                        </div>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong><?= lang('App.advanced_confirmation') ?>:</strong>
                            <?= lang('App.advanced_confirmation_text') ?>
                        </div>
                    </div>

                    <!-- Tab: Utilities (New) -->
                    <div class="tab-pane fade" id="utilities" role="tabpanel">
                        <h6 class="fw-bold mb-3"><?= lang('App.utilities') ?></h6>

                        <div class="card shadow-sm border p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.regenerate_seo_content') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.regenerate_help') ?></p>
                                </div>
                                <form action="<?= url_to('\App\Controllers\Admin\Settings::regenerateContent') ?>"
                                    method="post"
                                    onsubmit="return confirm('<?= lang('App.confirm_regenerate_content') ?>');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-sync-alt me-1"></i> Regenerate
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Image Optimization -->
                        <div class="card shadow-sm border p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.optimize_images') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.optimize_images_help') ?></p>
                                </div>
                                <button type="button" class="btn btn-success btn-sm" id="btnOptimizeImages">
                                    <i class="fas fa-images me-1"></i> <?= lang('App.optimize') ?>
                                </button>
                            </div>

                            <!-- Progress UI (hidden by default) -->
                            <div id="optimizeProgress" class="mt-3" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="fw-bold" id="optimizeStatusText"><?= lang('App.scanning') ?>...</small>
                                    <small class="text-muted" id="optimizeCounter">0 / 0</small>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                         id="optimizeProgressBar" role="progressbar"
                                         style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        0%
                                    </div>
                                </div>
                                <div id="optimizeLog" class="mt-2 small" style="max-height: 200px; overflow-y: auto; font-family: monospace; background: #f8f9fa; border-radius: 4px; padding: 8px;"></div>
                                <div id="optimizeSummary" class="mt-2" style="display: none;"></div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Asset Minification -->
                        <h6 class="fw-bold mb-3"><?= lang('App.minify_assets') ?></h6>

                        <!-- Toggle: Load Minified Assets -->
                        <div class="card shadow-sm border p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.minify_toggle_label') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.minify_toggle_help') ?></p>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="minifyAssetsToggle"
                                           <?= ($settings['minify_assets'] ?? '0') === '1' ? 'checked' : '' ?>
                                           style="width: 3em; height: 1.5em; cursor: pointer;">
                                </div>
                            </div>
                        </div>

                        <!-- Minify Now Button -->
                        <div class="card shadow-sm border p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.minify_assets') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.minify_assets_help') ?></p>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm" id="btnMinifyAssets">
                                    <i class="fas fa-compress-alt me-1"></i> <?= lang('App.minify_now') ?>
                                </button>
                            </div>

                            <!-- Minification Progress UI (hidden by default) -->
                            <div id="minifyProgress" class="mt-3" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <small class="fw-bold" id="minifyStatusText"><?= lang('App.minify_scanning') ?></small>
                                    <small class="text-muted" id="minifyCounter">0 / 0</small>
                                </div>
                                <div class="progress" style="height: 20px;">
                                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                                         id="minifyProgressBar" role="progressbar"
                                         style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                                        0%
                                    </div>
                                </div>
                                <div id="minifyLog" class="mt-2 small" style="max-height: 200px; overflow-y: auto; font-family: monospace; background: #f8f9fa; border-radius: 4px; padding: 8px;"></div>
                                <div id="minifySummary" class="mt-2" style="display: none;"></div>
                            </div>
                        </div>

                        <!-- Purge Minified Files -->
                        <div class="card shadow-sm border p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.minify_purge') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.minify_purge_help') ?></p>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm" id="btnPurgeMinified">
                                    <i class="fas fa-trash-alt me-1"></i> <?= lang('App.minify_purge') ?>
                                </button>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- CSS/JS Chunking -->
                        <h6 class="fw-bold mb-3"><?= lang('App.chunk_assets') ?></h6>

                        <!-- Generate Chunks -->
                        <div class="card shadow-sm border p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.chunk_generate') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.chunk_generate_help') ?></p>
                                </div>
                                <button type="button" class="btn btn-info btn-sm text-white" id="btnGenerateChunks">
                                    <i class="fas fa-layer-group me-1"></i> <?= lang('App.chunk_generate') ?>
                                </button>
                            </div>

                            <!-- Chunk Progress UI (hidden by default) -->
                            <div id="chunkProgress" class="mt-3" style="display: none;">
                                <div id="chunkLog" class="small" style="max-height: 200px; overflow-y: auto; font-family: monospace; background: #f8f9fa; border-radius: 4px; padding: 8px;"></div>
                                <div id="chunkSummary" class="mt-2" style="display: none;"></div>
                            </div>
                        </div>

                        <!-- Purge Chunks -->
                        <div class="card shadow-sm border p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.chunk_purge') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.chunk_purge_help') ?></p>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm" id="btnPurgeChunks">
                                    <i class="fas fa-trash-alt me-1"></i> <?= lang('App.chunk_purge') ?>
                                </button>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- HTML Minification -->
                        <h6 class="fw-bold mb-3"><?= lang('App.minify_html') ?></h6>

                        <div class="card shadow-sm border p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.minify_html_label') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.minify_html_help') ?></p>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch"
                                           id="htmlMinifyToggle"
                                           <?= ($settings['minify_html'] ?? '0') === '1' ? 'checked' : '' ?>
                                           style="width: 3em; height: 1.5em; cursor: pointer;">
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Cache Management -->
                        <h6 class="fw-bold mb-3"><?= lang('App.clear_cache') ?></h6>

                        <div class="card shadow-sm border p-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1"><?= lang('App.clear_cache') ?></h6>
                                    <p class="text-muted small mb-0"><?= lang('App.clear_cache_help') ?></p>
                                </div>
                                <button type="button" class="btn btn-warning btn-sm" id="btnClearCache">
                                    <i class="fas fa-broom me-1"></i> <?= lang('App.clear_cache') ?>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tab: Location (Mapbox) -->
                    <div class="tab-pane fade" id="location" role="tabpanel">
                        <h5 class="fw-bold mb-4 text-primary"><?= lang('App.location_settings') ?></h5>

                        <?php if (empty($mapboxAccessToken)): ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?= lang('App.mapbox_token_missing') ?>
                        </div>
                        <?php else: ?>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label
                                    class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.map_picker') ?></label>
                                <div id="admin-map" class="bg-light border overflow-hidden"
                                    style="height: 400px; width: 100%; border-radius: 8px; position: relative;">
                                    <div id="admin-map-placeholder"
                                        style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center;">
                                        <div class="text-muted text-center p-4">
                                            <i class="fas fa-map-marked-alt fa-3x mb-3 opacity-50"></i>
                                            <p class="mb-0 fw-medium">Map Loading...</p>
                                            <small class="text-muted">If the map doesn't appear, check your Mapbox
                                                Access
                                                Token in .env</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-text mt-2"><i class="fas fa-info-circle me-1"></i>
                                    <?= lang('App.click_to_pick') ?></div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold"><?= lang('App.latitude') ?></label>
                                <input type="text" class="form-control" name="map_lat" id="map_lat"
                                    value="<?= esc($settings['map_lat'] ?? '48.8666679') ?>" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold"><?= lang('App.longitude') ?></label>
                                <input type="text" class="form-control" name="map_lng" id="map_lng"
                                    value="<?= esc($settings['map_lng'] ?? '2.3678693') ?>" readonly>
                            </div>
                        </div>

                        <!-- Mapbox CSS & JS -->
                        <link href="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.css" rel="stylesheet">
                        <script src="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.js"></script>
                        <style>
                        #admin-map {
                            position: relative;
                        }

                        #admin-map .mapboxgl-canvas {
                            cursor: crosshair !important;
                        }

                        #admin-map .mapboxgl-canvas:active {
                            cursor: grabbing !important;
                        }
                        </style>
                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const token = '<?= $mapboxAccessToken ?>';
                            if (!token) return;

                            mapboxgl.accessToken = token;
                            let mapInitialized = false;

                            const tabEl = document.querySelector('button[data-bs-target="#location"]');
                            tabEl.addEventListener('shown.bs.tab', function() {
                                if (mapInitialized) {
                                    window._adminMap && window._adminMap.resize();
                                    return;
                                }
                                mapInitialized = true;

                                const lat = parseFloat(document.getElementById('map_lat').value) ||
                                    48.8666679;
                                const lng = parseFloat(document.getElementById('map_lng').value) ||
                                    2.3678693;

                                const map = new mapboxgl.Map({
                                    container: 'admin-map',
                                    style: 'mapbox://styles/mapbox/streets-v12',
                                    center: [lng, lat],
                                    zoom: 13
                                });
                                window._adminMap = map;

                                // Suppress missing sprite image warnings
                                map.on('styleimagemissing', function(e) {
                                    if (!map.hasImage(e.id)) {
                                        map.addImage(e.id, { width: 1, height: 1, data: new Uint8Array(4) });
                                    }
                                });

                                map.on('load', function() {
                                    const ph = document.getElementById('admin-map-placeholder');
                                    if (ph) ph.remove();
                                    map.resize();
                                });

                                map.addControl(new mapboxgl.NavigationControl(), 'top-right');

                                const marker = new mapboxgl.Marker({
                                        color: '#ff6600',
                                        draggable: true
                                    })
                                    .setLngLat([lng, lat])
                                    .addTo(map);

                                function updateInputs(lngLat) {
                                    document.getElementById('map_lat').value = lngLat.lat.toFixed(7);
                                    document.getElementById('map_lng').value = lngLat.lng.toFixed(7);
                                }

                                marker.on('dragend', function() {
                                    updateInputs(marker.getLngLat());
                                });

                                map.on('click', function(e) {
                                    marker.setLngLat(e.lngLat);
                                    updateInputs(e.lngLat);
                                });

                                // Suppress missing sprite image warnings
                                map.on('styleimagemissing', function(e) {
                                    if (!map.hasImage(e.id)) {
                                        map.addImage(e.id, {
                                            width: 1,
                                            height: 1,
                                            data: new Uint8Array(4)
                                        });
                                    }
                                });
                            });
                        });
                        </script>
                        <?php endif; ?>
                    </div>

                    <!-- Tab: Hero Sliders -->
                    <div class="tab-pane fade" id="sliders" role="tabpanel">
                        <h5 class="fw-bold mb-4 text-primary"><?= lang('App.hero_sliders') ?></h5>
                        <p class="text-muted mb-4"><?= lang('App.hero_sliders_subtitle') ?></p>

                        <!-- Slider Interval Setting -->
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slider_interval') ?></label>
                                <input type="number" class="form-control" name="slider_interval"
                                    value="<?= esc($settings['slider_interval'] ?? '6000') ?>"
                                    min="2000" max="30000" step="500" placeholder="6000">
                                <div class="form-text"><?= lang('App.slider_interval_help') ?></div>
                            </div>
                        </div>

                        <hr class="mb-4">

                        <!-- Slides Container -->
                        <div id="slides-container">
                            <?php
                            $heroSliders = json_decode($settings['hero_sliders'] ?? '[]', true);
                            if (empty($heroSliders) || !is_array($heroSliders)):
                            ?>
                            <div id="no-slides-msg" class="alert alert-light border-dashed text-center text-muted py-4 mb-3">
                                <i class="fas fa-images fa-2x mb-2 opacity-50"></i><br>
                                <?= lang('App.no_slides_msg') ?>
                            </div>
                            <?php
                            else:
                                foreach ($heroSliders as $idx => $slide):
                            ?>
                            <div class="card border shadow-sm mb-3 slide-card">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold small text-uppercase text-muted">
                                        <i class="fas fa-grip-vertical me-2 text-secondary"></i>
                                        <?= lang('App.slide') ?> #<span class="slide-number"><?= $idx + 1 ?></span>
                                    </span>
                                    <button type="button" class="btn btn-outline-danger btn-sm remove-slide-btn">
                                        <i class="fas fa-trash me-1"></i><?= lang('App.remove_slide') ?>
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_title') ?></label>
                                            <input type="text" class="form-control" name="slide_title[]"
                                                value="<?= esc($slide['title'] ?? '') ?>" placeholder="Building Innovation">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_image') ?></label>
                                            <input type="file" class="form-control" name="slide_image_<?= $idx ?>" accept="image/*">
                                            <?php if (!empty($slide['image'])): ?>
                                            <div class="mt-2 p-1 border rounded d-inline-block bg-light">
                                                <img src="<?= base_url($slide['image']) ?>" height="60" alt="Slide Image" class="rounded">
                                            </div>
                                            <input type="hidden" name="slide_existing_image[]" value="<?= esc($slide['image']) ?>">
                                            <?php else: ?>
                                            <input type="hidden" name="slide_existing_image[]" value="">
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_description') ?></label>
                                            <textarea class="form-control" name="slide_description[]" rows="2"
                                                placeholder="We deliver high-quality construction solutions..."><?= esc($slide['description'] ?? '') ?></textarea>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_button_optional') ?></label>
                                            <div class="row g-2">
                                                <div class="col-md-5">
                                                    <input type="text" class="form-control" name="slide_button_text[]"
                                                        value="<?= esc($slide['button_text'] ?? '') ?>" placeholder="<?= lang('App.slide_button_text') ?>">
                                                </div>
                                                <div class="col-md-7">
                                                    <input type="url" class="form-control" name="slide_button_url[]"
                                                        value="<?= esc($slide['button_url'] ?? '') ?>" placeholder="<?= lang('App.slide_button_url') ?> (https://...)">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php
                                endforeach;
                            endif;
                            ?>
                        </div>

                        <button type="button" class="btn btn-outline-primary mt-2" id="add-slide-btn">
                            <i class="fas fa-plus me-1"></i> <?= lang('App.add_slide') ?>
                        </button>

                        <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const slidesContainer = document.getElementById('slides-container');
                            const addSlideBtn = document.getElementById('add-slide-btn');
                            let slideCounter = <?= !empty($heroSliders) ? count($heroSliders) : 0 ?>;

                            function renumberSlides() {
                                const cards = slidesContainer.querySelectorAll('.slide-card');
                                cards.forEach(function(card, i) {
                                    card.querySelector('.slide-number').textContent = i + 1;
                                    // Update file input name to reflect new index
                                    const fileInput = card.querySelector('input[type="file"]');
                                    if (fileInput) {
                                        fileInput.name = 'slide_image_' + i;
                                    }
                                });
                            }

                            addSlideBtn.addEventListener('click', function() {
                                const emptyMsg = document.getElementById('no-slides-msg');
                                if (emptyMsg) emptyMsg.remove();

                                const idx = slideCounter++;
                                const card = document.createElement('div');
                                card.className = 'card border shadow-sm mb-3 slide-card';
                                card.innerHTML = `
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                        <span class="fw-bold small text-uppercase text-muted">
                                            <i class="fas fa-grip-vertical me-2 text-secondary"></i>
                                            <?= lang('App.slide') ?> #<span class="slide-number">${idx + 1}</span>
                                        </span>
                                        <button type="button" class="btn btn-outline-danger btn-sm remove-slide-btn">
                                            <i class="fas fa-trash me-1"></i><?= lang('App.remove_slide') ?>
                                        </button>
                                    </div>
                                    <div class="card-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_title') ?></label>
                                                <input type="text" class="form-control" name="slide_title[]" placeholder="Building Innovation">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_image') ?></label>
                                                <input type="file" class="form-control" name="slide_image_${idx}" accept="image/*">
                                                <input type="hidden" name="slide_existing_image[]" value="">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_description') ?></label>
                                                <textarea class="form-control" name="slide_description[]" rows="2"
                                                    placeholder="We deliver high-quality construction solutions..."></textarea>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-bold small text-uppercase text-muted"><?= lang('App.slide_button_optional') ?></label>
                                                <div class="row g-2">
                                                    <div class="col-md-5">
                                                        <input type="text" class="form-control" name="slide_button_text[]" placeholder="<?= lang('App.slide_button_text') ?>">
                                                    </div>
                                                    <div class="col-md-7">
                                                        <input type="url" class="form-control" name="slide_button_url[]" placeholder="<?= lang('App.slide_button_url') ?> (https://...)">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                                slidesContainer.appendChild(card);
                                renumberSlides();
                            });

                            slidesContainer.addEventListener('click', function(e) {
                                if (e.target.closest('.remove-slide-btn')) {
                                    e.target.closest('.slide-card').remove();
                                    renumberSlides();
                                }
                            });
                        });
                        </script>
                    </div>

                </div><!-- /.tab-content -->
            </div><!-- /.card-body -->

            <div class="card-footer bg-white border-top-0 d-flex justify-content-end py-3 px-4">
                <button type="submit" class="btn btn-primary d-flex align-items-center gap-2 px-4">
                    <i class="fas fa-save"></i>
                    <span><?= lang('App.save_changes') ?></span>
                </button>
            </div>
        </div><!-- /.card -->
        </div><!-- /.col-lg-9 -->
        </div><!-- /.row -->
    </form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function() {
    const btn          = document.getElementById('btnOptimizeImages');
    const progressWrap = document.getElementById('optimizeProgress');
    const statusText   = document.getElementById('optimizeStatusText');
    const counter      = document.getElementById('optimizeCounter');
    const progressBar  = document.getElementById('optimizeProgressBar');
    const logEl        = document.getElementById('optimizeLog');
    const summaryEl    = document.getElementById('optimizeSummary');

    if (!btn) return;

    const BATCH_SIZE = 5;
    const SCAN_URL   = '<?= base_url("admin/settings/optimize-images-scan") ?>';
    const BATCH_URL  = '<?= base_url("admin/settings/optimize-images-batch") ?>';

    function updateProgress(current, total) {
        const pct = total > 0 ? Math.round((current / total) * 100) : 0;
        progressBar.style.width = pct + '%';
        progressBar.textContent = pct + '%';
        progressBar.setAttribute('aria-valuenow', pct);
        counter.textContent = current + ' / ' + total;
    }

    function appendLog(text, type) {
        const line = document.createElement('div');
        if (type === 'success')  line.style.color = '#198754';
        else if (type === 'skip') line.style.color = '#6c757d';
        else if (type === 'error') line.style.color = '#dc3545';
        line.textContent = text;
        logEl.appendChild(line);
        logEl.scrollTop = logEl.scrollHeight;
    }

    async function postJSON(url, data) {
        const resp = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(data),
        });
        return await resp.json();
    }

    btn.addEventListener('click', async function() {
        btn.disabled = true;
        progressWrap.style.display = 'block';
        summaryEl.style.display = 'none';
        logEl.innerHTML = '';
        progressBar.classList.add('progress-bar-animated');
        updateProgress(0, 0);
        statusText.textContent = '<?= lang("App.scanning") ?>...';

        try {
            // Step 1: Scan
            const scan = await postJSON(SCAN_URL, {});
            if (!scan.success) {
                statusText.textContent = '<?= lang("App.error") ?>';
                appendLog(scan.error || 'Scan failed.', 'error');
                btn.disabled = false;
                return;
            }

            const files = scan.files;
            const total = files.length;

            if (total === 0) {
                statusText.textContent = '<?= lang("App.completed") ?>';
                appendLog('<?= lang("App.no_images_to_optimize") ?>', 'skip');
                btn.disabled = false;
                return;
            }

            appendLog(total + ' <?= lang("App.images_found") ?>. <?= lang("App.supported_formats") ?>: ' + scan.formats.join(', '), 'success');
            statusText.textContent = '<?= lang("App.optimizing") ?>...';
            updateProgress(0, total);

            let processed = 0;
            let optimized = 0;
            let skipped   = 0;
            let failed    = 0;

            // Step 2: Process in batches
            for (let i = 0; i < total; i += BATCH_SIZE) {
                const batch = files.slice(i, i + BATCH_SIZE);

                const result = await postJSON(BATCH_URL, { files: batch });

                if (result.success && result.results) {
                    for (const r of result.results) {
                        processed++;
                        if (r.status === 'optimized') {
                            optimized++;
                            appendLog('✓ ' + r.file + ' → ' + r.result, 'success');
                        } else if (r.status === 'skipped') {
                            skipped++;
                            appendLog('– ' + r.file + ' (<?= lang("App.skipped") ?>)', 'skip');
                        } else {
                            failed++;
                            appendLog('✗ ' + r.file + ': ' + (r.error || '<?= lang("App.unknown_error") ?>'), 'error');
                        }
                        updateProgress(processed, total);
                    }
                } else {
                    // Entire batch failed
                    for (const f of batch) {
                        processed++;
                        failed++;
                        appendLog('✗ ' + f + ': batch error', 'error');
                        updateProgress(processed, total);
                    }
                }
            }

            // Step 3: Summary
            statusText.textContent = '<?= lang("App.completed") ?>!';
            progressBar.classList.remove('progress-bar-animated');
            summaryEl.style.display = 'block';
            summaryEl.innerHTML = '<div class="alert alert-info mb-0 py-2 small">'
                + '<strong><?= lang("App.summary") ?>:</strong> '
                + '<?= lang("App.optimized_count") ?>: <span class="text-success fw-bold">' + optimized + '</span>, '
                + '<?= lang("App.skipped") ?>: <span class="text-muted fw-bold">' + skipped + '</span>, '
                + '<?= lang("App.failed") ?>: <span class="text-danger fw-bold">' + failed + '</span>'
                + '</div>';

        } catch (err) {
            statusText.textContent = '<?= lang("App.error") ?>';
            appendLog('<?= lang("App.unexpected_error") ?>: ' + err.message, 'error');
        }

        btn.disabled = false;
    });
})();
</script>

<!-- Asset Minification Scripts -->
<script>
(function() {
    const CSRF_NAME  = '<?= csrf_token() ?>';
    const CSRF_HASH  = '<?= csrf_hash() ?>';
    const SCAN_URL   = '<?= base_url("admin/settings/minify-assets-scan") ?>';
    const BATCH_URL  = '<?= base_url("admin/settings/minify-assets-batch") ?>';
    const TOGGLE_URL = '<?= base_url("admin/settings/minify-assets-toggle") ?>';
    const PURGE_URL  = '<?= base_url("admin/settings/minify-assets-purge") ?>';
    const BATCH_SIZE = 5;

    async function postJSON(url, body) {
        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                [CSRF_NAME]: CSRF_HASH
            },
            body: JSON.stringify(Object.assign({}, body, { [CSRF_NAME]: CSRF_HASH }))
        });
        return res.json();
    }

    // --- Minify Now ---
    const btnMinify    = document.getElementById('btnMinifyAssets');
    const progressEl   = document.getElementById('minifyProgress');
    const statusText   = document.getElementById('minifyStatusText');
    const counter      = document.getElementById('minifyCounter');
    const progressBar  = document.getElementById('minifyProgressBar');
    const logEl        = document.getElementById('minifyLog');
    const summaryEl    = document.getElementById('minifySummary');

    function updateMinifyProgress(done, total) {
        const pct = total > 0 ? Math.round((done / total) * 100) : 0;
        progressBar.style.width = pct + '%';
        progressBar.textContent = pct + '%';
        progressBar.setAttribute('aria-valuenow', pct);
        counter.textContent = done + ' / ' + total;
    }

    function appendMinifyLog(msg, type) {
        const line = document.createElement('div');
        line.textContent = msg;
        if (type === 'success') line.style.color = '#198754';
        else if (type === 'error') line.style.color = '#dc3545';
        else if (type === 'skip') line.style.color = '#6c757d';
        logEl.appendChild(line);
        logEl.scrollTop = logEl.scrollHeight;
    }

    if (btnMinify) {
        btnMinify.addEventListener('click', async function() {
            btnMinify.disabled = true;
            progressEl.style.display = 'block';
            summaryEl.style.display = 'none';
            logEl.innerHTML = '';
            progressBar.classList.add('progress-bar-animated');
            statusText.textContent = '<?= lang("App.minify_scanning") ?>';
            updateMinifyProgress(0, 0);

            try {
                // Step 1: Scan
                const scan = await postJSON(SCAN_URL, {});
                if (!scan.success) {
                    statusText.textContent = '<?= lang("App.error") ?>';
                    appendMinifyLog(scan.error || 'Scan failed.', 'error');
                    btnMinify.disabled = false;
                    return;
                }

                const files = scan.files.map(f => f.path);
                const total = files.length;

                if (total === 0) {
                    statusText.textContent = '<?= lang("App.completed") ?>';
                    appendMinifyLog('<?= lang("App.minify_no_files") ?>', 'skip');
                    btnMinify.disabled = false;
                    return;
                }

                appendMinifyLog(total + ' <?= lang("App.minify_files_found") ?>.', 'success');
                statusText.textContent = '<?= lang("App.minify_processing") ?>...';
                updateMinifyProgress(0, total);

                let processed = 0;
                let minified  = 0;
                let failed    = 0;
                let totalSaved = 0;
                let totalOriginal = 0;

                // Step 2: Batch process
                for (let i = 0; i < total; i += BATCH_SIZE) {
                    const batch  = files.slice(i, i + BATCH_SIZE);
                    const result = await postJSON(BATCH_URL, { files: batch });

                    if (result.success && result.results) {
                        for (const r of result.results) {
                            processed++;
                            if (r.status === 'minified') {
                                minified++;
                                totalOriginal += r.original_size || 0;
                                totalSaved += (r.original_size || 0) - (r.minified_size || 0);
                                appendMinifyLog('✓ ' + r.file + ' → ' + r.savings + ' <?= lang("App.minify_savings") ?>', 'success');
                            } else {
                                failed++;
                                appendMinifyLog('✗ ' + r.file + ': ' + (r.error || '<?= lang("App.unknown_error") ?>'), 'error');
                            }
                            updateMinifyProgress(processed, total);
                        }
                    } else {
                        for (const f of batch) {
                            processed++;
                            failed++;
                            appendMinifyLog('✗ ' + f + ': batch error', 'error');
                            updateMinifyProgress(processed, total);
                        }
                    }
                }

                // Step 3: Summary
                statusText.textContent = '<?= lang("App.minify_completed") ?>!';
                progressBar.classList.remove('progress-bar-animated');
                summaryEl.style.display = 'block';

                const savedKB = (totalSaved / 1024).toFixed(1);
                const overallPct = totalOriginal > 0 ? Math.round((totalSaved / totalOriginal) * 100) : 0;

                summaryEl.innerHTML = '<div class="alert alert-info mb-0 py-2 small">'
                    + '<strong><?= lang("App.summary") ?>:</strong> '
                    + '<?= lang("App.minify_completed") ?>: <span class="text-success fw-bold">' + minified + '</span>, '
                    + '<?= lang("App.failed") ?>: <span class="text-danger fw-bold">' + failed + '</span>, '
                    + '<?= lang("App.minify_savings") ?>: <span class="text-primary fw-bold">' + savedKB + ' KB (' + overallPct + '%)</span>'
                    + '</div>';

            } catch (err) {
                statusText.textContent = '<?= lang("App.error") ?>';
                appendMinifyLog('<?= lang("App.unexpected_error") ?>: ' + err.message, 'error');
            }

            btnMinify.disabled = false;
        });
    }

    // --- Toggle Minification ---
    const toggleSwitch = document.getElementById('minifyAssetsToggle');
    if (toggleSwitch) {
        toggleSwitch.addEventListener('change', async function() {
            const enabled = this.checked;
            try {
                const result = await postJSON(TOGGLE_URL, { enabled: enabled });
                if (result.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: enabled ? '<?= lang("App.minify_enabled") ?>' : '<?= lang("App.minify_disabled") ?>',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                        });
                    }
                }
            } catch (err) {
                // Revert toggle on error
                this.checked = !enabled;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: '<?= lang("App.error") ?>', text: err.message });
                }
            }
        });
    }

    // --- Purge Minified Files ---
    const btnPurge = document.getElementById('btnPurgeMinified');
    if (btnPurge) {
        btnPurge.addEventListener('click', async function() {
            if (typeof Swal !== 'undefined') {
                const confirm = await Swal.fire({
                    title: <?= json_encode(lang('App.minify_purge')) ?>,
                    text: <?= json_encode(lang('App.minify_purge_confirm')) ?>,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: <?= json_encode(lang('App.delete')) ?>,
                    cancelButtonText: <?= json_encode(lang('App.cancel')) ?>,
                });
                if (!confirm.isConfirmed) return;
            }

            btnPurge.disabled = true;
            try {
                const result = await postJSON(PURGE_URL, {});
                if (result.success) {
                    // Uncheck the toggle
                    if (toggleSwitch) toggleSwitch.checked = false;

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: '<?= lang("App.minify_purged") ?>',
                            text: result.removed + ' files removed',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    }
                }
            } catch (err) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: '<?= lang("App.error") ?>', text: err.message });
                }
            }
            btnPurge.disabled = false;
        });
    }

    // --- Generate Chunks ---
    const CHUNK_URL = '<?= base_url("admin/settings/generate-chunks") ?>';
    const PURGE_CHUNKS_URL = '<?= base_url("admin/settings/purge-chunks") ?>';
    const btnGenChunks = document.getElementById('btnGenerateChunks');
    const chunkProgress = document.getElementById('chunkProgress');
    const chunkLog = document.getElementById('chunkLog');
    const chunkSummary = document.getElementById('chunkSummary');

    function appendChunkLog(msg, type) {
        const line = document.createElement('div');
        line.textContent = msg;
        if (type === 'success') line.style.color = '#198754';
        else if (type === 'error') line.style.color = '#dc3545';
        else if (type === 'info') line.style.color = '#0dcaf0';
        chunkLog.appendChild(line);
        chunkLog.scrollTop = chunkLog.scrollHeight;
    }

    if (btnGenChunks) {
        btnGenChunks.addEventListener('click', async function() {
            btnGenChunks.disabled = true;
            chunkProgress.style.display = 'block';
            chunkSummary.style.display = 'none';
            chunkLog.innerHTML = '';
            appendChunkLog('<?= lang("App.chunk_scanning") ?>...', 'info');

            try {
                const result = await postJSON(CHUNK_URL, {});
                if (result.success) {
                    let totalChunks = 0;
                    let totalSaved = 0;
                    let totalOriginal = 0;

                    for (const file of (result.results || [])) {
                        if (file.status === 'chunked') {
                            appendChunkLog('✓ ' + file.file + ' → ' + file.chunk_count + ' <?= lang("App.chunks") ?> (' + file.savings + ' <?= lang("App.minify_savings") ?>)', 'success');
                            totalChunks += file.chunk_count;
                            totalOriginal += file.original_size || 0;
                            totalSaved += (file.original_size || 0) - (file.total_minified || 0);

                            for (const chunk of (file.chunks || [])) {
                                const sizeKB = ((chunk.min_size || 0) / 1024).toFixed(1);
                                appendChunkLog('  └─ ' + chunk.chunk + ': ' + sizeKB + ' KB', chunk.status === 'generated' ? 'success' : 'error');
                            }
                        } else {
                            appendChunkLog('✗ ' + file.file + ': ' + (file.error || '<?= lang("App.unknown_error") ?>'), 'error');
                        }
                    }

                    chunkSummary.style.display = 'block';
                    const savedKB = (totalSaved / 1024).toFixed(1);
                    const overallPct = totalOriginal > 0 ? Math.round((totalSaved / totalOriginal) * 100) : 0;
                    chunkSummary.innerHTML = '<div class="alert alert-info mb-0 py-2 small">'
                        + '<strong><?= lang("App.summary") ?>:</strong> '
                        + totalChunks + ' <?= lang("App.chunks") ?> <?= lang("App.chunk_generated_msg") ?>, '
                        + '<?= lang("App.minify_savings") ?>: <span class="text-primary fw-bold">' + savedKB + ' KB (' + overallPct + '%)</span>'
                        + '</div>';
                } else {
                    appendChunkLog(result.error || '<?= lang("App.unknown_error") ?>', 'error');
                }
            } catch (err) {
                appendChunkLog('<?= lang("App.unexpected_error") ?>: ' + err.message, 'error');
            }

            btnGenChunks.disabled = false;
        });
    }

    // --- Purge Chunks ---
    const btnPurgeChunks = document.getElementById('btnPurgeChunks');
    if (btnPurgeChunks) {
        btnPurgeChunks.addEventListener('click', async function() {
            if (typeof Swal !== 'undefined') {
                const confirm = await Swal.fire({
                    title: <?= json_encode(lang('App.chunk_purge')) ?>,
                    text: <?= json_encode(lang('App.chunk_purge_confirm')) ?>,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    confirmButtonText: <?= json_encode(lang('App.delete')) ?>,
                    cancelButtonText: <?= json_encode(lang('App.cancel')) ?>,
                });
                if (!confirm.isConfirmed) return;
            }

            btnPurgeChunks.disabled = true;
            try {
                const result = await postJSON(PURGE_CHUNKS_URL, {});
                if (result.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: '<?= lang("App.chunk_purged") ?>',
                            text: result.removed + ' <?= lang("App.chunk_files_removed") ?>',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    }
                }
            } catch (err) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: '<?= lang("App.error") ?>', text: err.message });
                }
            }
            btnPurgeChunks.disabled = false;
        });
    }

    // --- Toggle HTML Minification ---
    const htmlMinifyToggle = document.getElementById('htmlMinifyToggle');
    if (htmlMinifyToggle) {
        htmlMinifyToggle.addEventListener('change', async function() {
            const enabled = this.checked;
            try {
                const result = await postJSON('<?= base_url("admin/settings/html-minify-toggle") ?>', { enabled: enabled });
                if (result.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: enabled ? '<?= lang("App.minify_html_enabled") ?>' : '<?= lang("App.minify_html_disabled") ?>',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            timerProgressBar: true,
                        });
                    }
                }
            } catch (err) {
                this.checked = !enabled;
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: '<?= lang("App.error") ?>', text: err.message });
                }
            }
        });
    }

    // --- Clear Cache ---
    const btnClearCache = document.getElementById('btnClearCache');
    if (btnClearCache) {
        btnClearCache.addEventListener('click', async function() {
            if (typeof Swal !== 'undefined') {
                const confirm = await Swal.fire({
                    title: <?= json_encode(lang('App.clear_cache')) ?>,
                    text: <?= json_encode(lang('App.clear_cache_confirm')) ?>,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ffc107',
                    confirmButtonText: <?= json_encode(lang('App.clear_cache')) ?>,
                    cancelButtonText: <?= json_encode(lang('App.cancel')) ?>,
                });
                if (!confirm.isConfirmed) return;
            }

            btnClearCache.disabled = true;
            try {
                const result = await postJSON('<?= base_url("admin/settings/clear-cache") ?>', {});
                if (result.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: '<?= lang("App.cache_cleared_success") ?>',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                            timerProgressBar: true,
                        });
                    }
                }
            } catch (err) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'error', title: '<?= lang("App.error") ?>', text: err.message });
                }
            }
            btnClearCache.disabled = false;
        });
    }
})();
</script>
<?= $this->endSection() ?>