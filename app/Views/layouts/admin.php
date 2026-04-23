<!DOCTYPE html>
<html lang="<?= service('request')->getLocale() ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($siteSettings['site_name'] ?? 'Constructions Innovation') ?> - <?= lang('App.admin_portal') ?></title>

    <!-- Meta Tags -->
    <meta name="description" content="<?= esc($siteSettings['meta_description'] ?? '') ?>">
    <meta name="robots" content="noindex, nofollow"> <!-- Admin pages should generally not be indexed -->

    <!-- Favicon -->
    <?php if (!empty($siteSettings['site_favicon'])): ?>
    <link rel="icon" href="<?= base_url($siteSettings['site_favicon']) ?>">
    <?php endif; ?>

    <!-- PWA -->
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">
    <meta name="theme-color" content="<?= esc($siteSettings['theme_color'] ?? '#ff6600') ?>">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?= esc($siteSettings['app_short_name'] ?? 'Admin') ?>">
    <?php if (!empty($siteSettings['pwa_icon_192'])): ?>
    <link rel="apple-touch-icon" href="<?= base_url($siteSettings['pwa_icon_192']) ?>">
    <?php endif; ?>

    <!-- Preconnect -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">
    <link rel="dns-prefetch" href="//cdn.datatables.net">
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome (deferred) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        media="print" onload="this.media='all'">
    <noscript><link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"></noscript>

    <!-- Google Fonts (deferred) -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"
        media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet"></noscript>

    <!-- DataTables (deferred) -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet"
        media="print" onload="this.media='all'">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet"
        media="print" onload="this.media='all'">
    <!-- CKEditor 5 (self-hosted) -->
    <link rel="stylesheet" href="<?= base_url('assets/admin/vendor/ckeditor5/ckeditor5.css') ?>" />
    <style>
    .ck-editor__editable[role="textbox"] {
        min-height: 400px;
    }

    .ck-content .image {
        max-width: 80%;
        margin: 20px auto;
    }

    .ck-word-count-wrapper {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        padding: 0.5rem 0;
        color: #6c757d;
        font-size: 0.8rem;
    }
    </style>
    <!-- Custom CSS -->
    <link href="<?= asset_url('assets/admin/css/style.css') ?>" rel="stylesheet">
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <?php if (!empty($siteSettings['site_logo'])): ?>
            <div class="sidebar-logo-container">
                <img src="<?= base_url($siteSettings['site_logo']) ?>"
                    alt="<?= esc($siteSettings['site_name'] ?? 'Logo') ?>" style="max-height: 40px; width: auto;">
            </div>
            <?php else: ?>
            <h4><?= isset($siteSettings['site_name']) ? strtoupper(esc($siteSettings['site_name'])) : 'CONSTRUCTION' ?>
            </h4>
            <?php endif; ?>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Dashboard::index') ?>"
                    class="<?= uri_string() == 'admin/dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-home"></i> <?= lang('App.dashboard') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Posts::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/posts') ? 'active' : '' ?>">
                    <i class="fas fa-newspaper"></i> <?= lang('App.blog_posts') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Projects::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/projects') ? 'active' : '' ?>">
                    <i class="fas fa-project-diagram"></i> <?= lang('App.projects') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Pages::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/pages') ? 'active' : '' ?>">
                    <i class="fas fa-file-alt"></i> <?= lang('App.pages') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Locations::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/locations') ? 'active' : '' ?>">
                    <i class="fas fa-map-marker-alt"></i> <?= lang('App.locations') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Settings::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/settings') ? 'active' : '' ?>">
                    <i class="fas fa-cog"></i> <?= lang('App.website_settings') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Menus::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/menus') ? 'active' : '' ?>">
                    <i class="fas fa-bars"></i> <?= lang('App.menus') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Redirects::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/redirects') ? 'active' : '' ?>">
                    <i class="fas fa-route"></i> <?= lang('App.redirects_manager') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\ContactMessages::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/contact-messages') ? 'active' : '' ?>">
                    <i class="fas fa-envelope"></i> <?= lang('App.contact_messages') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\LocationQuotes::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/location-quotes') ? 'active' : '' ?>">
                    <i class="fas fa-quote-left"></i> <?= lang('App.get_a_quote') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Newsletter::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/newsletter') ? 'active' : '' ?>">
                    <i class="fas fa-paper-plane"></i> <?= lang('App.newsletter') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\PayPalTransactions::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/paypal') ? 'active' : '' ?>">
                    <i class="fab fa-paypal"></i> <?= lang('App.payments') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('\App\Controllers\Admin\Admins::index') ?>"
                    class="<?= str_contains(uri_string(), 'admin/admins') ? 'active' : '' ?>">
                    <i class="fas fa-users-cog"></i> <?= lang('App.manage_admins') ?>
                </a>
            </li>
            <li>
                <a href="<?= url_to('Auth::logout') ?>" class="text-danger">
                    <i class="fas fa-sign-out-alt"></i> <?= lang('App.logout') ?>
                </a>
            </li>
        </ul>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="page-title">
                <button class="btn btn-link text-dark me-2" id="sidebar-toggle" style="display:none;">
                    <i class="fas fa-bars fa-lg"></i>
                </button>
            </div>

            <div class="d-flex align-items-center gap-3">

                <!-- Language Switcher -->
                <div class="dropdown">
                    <button class="btn btn-light shadow-sm dropdown-toggle d-flex align-items-center gap-2"
                        type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        style="border: 1px solid #eee; padding: 0.5rem 1rem; border-radius: 50px;">
                        <i class="fas fa-globe text-muted"></i>
                        <span class="d-none d-sm-inline"><?= strtoupper(service('request')->getLocale()) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2">
                        <li><a class="dropdown-item d-flex align-items-center gap-2"
                                href="<?= url_to('\App\Controllers\Admin\Dashboard::setLanguage', 'fr') ?>">
                                <span
                                    class="<?= service('request')->getLocale() == 'fr' ? 'fw-bold text-primary' : '' ?>">Français</span>
                                <?php if (service('request')->getLocale() == 'fr'): ?><i
                                    class="fas fa-check text-primary ms-auto"></i><?php endif; ?>
                            </a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2"
                                href="<?= url_to('\App\Controllers\Admin\Dashboard::setLanguage', 'en') ?>">
                                <span
                                    class="<?= service('request')->getLocale() == 'en' ? 'fw-bold text-primary' : '' ?>">English</span>
                                <?php if (service('request')->getLocale() == 'en'): ?><i
                                    class="fas fa-check text-primary ms-auto"></i><?php endif; ?>
                            </a></li>
                    </ul>
                </div>

                <a href="<?= base_url() ?>" target="_blank"
                    class="btn btn-light shadow-sm d-flex align-items-center gap-2 text-dark text-decoration-none"
                    style="border: 1px solid #eee; padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.9rem; font-weight: 500;">
                    <i class="fas fa-external-link-alt text-primary"></i>
                    <span class="d-none d-sm-inline"><?= lang('App.view_website') ?></span>
                </a>

                <a href="<?= url_to('\App\Controllers\Admin\Admins::profile') ?>"
                    class="text-decoration-none text-dark">
                    <div class="user-profile">
                        <div class="user-info d-none d-sm-block">
                            <span>
                                <?= session('auth_username') ?>
                            </span>
                            <small>Admin</small>
                        </div>
                        <?php if (session('auth_user_image')): ?>
                        <img src="<?= base_url(session('auth_user_image')) ?>" alt="User" class="avatar rounded-circle"
                            style="object-fit:cover; width: 40px; height: 40px;">
                        <?php else: ?>
                        <div class="avatar">
                            <?= strtoupper(substr(session('auth_username'), 0, 1)) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
        </div>

        <!-- Content Area -->
        <?= $this->renderSection('content') ?>

    </div>

    <!-- Scripts -->
    <script>
    window.translations = {
        areYouSure: "<?= lang('App.are_you_sure') ?>",
        irreversibleAction: "<?= lang('App.irreversible_action') ?>",
        yesDelete: "<?= lang('App.yes_delete') ?>",
        yesProceed: "<?= lang('App.yes_proceed') ?>",
        cancel: "<?= lang('App.cancel') ?>"
    };
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- CKEditor 5 (self-hosted) -->
    <script src="<?= base_url('assets/admin/vendor/ckeditor5/ckeditor5.umd.js') ?>"></script>
    <?php if ($currentLocale === 'fr'): ?>
    <script src="<?= base_url('assets/admin/vendor/ckeditor5/translations/fr.umd.js') ?>"></script>
    <?php endif; ?>

    <!-- Custom JS -->
    <script src="<?= asset_url('assets/admin/js/main.js') ?>"></script>

    <!-- CKEditor 5 Auto-Init -->
    <script>
    (function() {
        const editorElements = document.querySelectorAll('.ckeditor');
        if (!editorElements.length) return;

        const {
            ClassicEditor,
            Essentials,
            Paragraph,
            Heading,
            Style,
            Bold,
            Italic,
            Underline,
            Strikethrough,
            Subscript,
            Superscript,
            Code,
            Font,
            Highlight,
            RemoveFormat,
            Alignment,
            List,
            ListProperties,
            TodoList,
            Indent,
            IndentBlock,
            Link,
            AutoLink,
            Image,
            ImageCaption,
            ImageInsert,
            ImageResize,
            ImageStyle,
            ImageToolbar,
            MediaEmbed,
            Table,
            TableToolbar,
            TableCaption,
            TableColumnResize,
            TableProperties,
            TableCellProperties,
            BlockQuote,
            CodeBlock,
            FindAndReplace,
            SelectAll,
            HorizontalLine,
            PageBreak,
            SpecialCharacters,
            SpecialCharactersEssentials,
            SpecialCharactersArrows,
            SpecialCharactersCurrency,
            SpecialCharactersLatin,
            SpecialCharactersMathematical,
            SpecialCharactersText,
            SourceEditing,
            ShowBlocks,
            GeneralHtmlSupport,
            HtmlEmbed,
            HtmlComment,
            WordCount,
            Autoformat,
            TextTransformation,
            PasteFromOffice,
            Mention,
            Base64UploadAdapter
        } = CKEDITOR;

        editorElements.forEach(function(el) {
            ClassicEditor
                .create(el, {
                    licenseKey: 'GPL',
                    language: '<?= $currentLocale ?>',
                    plugins: [
                        Essentials, Paragraph, Heading,
                        Bold, Italic, Underline, Strikethrough, Subscript, Superscript, Code,
                        Font, Highlight, RemoveFormat,
                        Alignment,
                        List, ListProperties, TodoList,
                        Indent, IndentBlock,
                        Link, AutoLink,
                        Image, ImageCaption, ImageInsert, ImageResize, ImageStyle, ImageToolbar,
                        Base64UploadAdapter,
                        MediaEmbed,
                        Table, TableToolbar, TableCaption, TableColumnResize, TableProperties,
                        TableCellProperties,
                        BlockQuote, CodeBlock,
                        FindAndReplace, SelectAll,
                        HorizontalLine, PageBreak,
                        SpecialCharacters, SpecialCharactersEssentials, SpecialCharactersArrows,
                        SpecialCharactersCurrency, SpecialCharactersLatin,
                        SpecialCharactersMathematical, SpecialCharactersText,
                        SourceEditing, ShowBlocks,
                        GeneralHtmlSupport, HtmlEmbed, HtmlComment,
                        WordCount,
                        Autoformat, TextTransformation,
                        PasteFromOffice
                    ],
                    toolbar: {
                        items: [
                            'undo', 'redo',
                            '|',
                            'heading',
                            '|',
                            'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript',
                            'superscript', 'removeFormat',
                            '|',
                            'bulletedList', 'numberedList', 'todoList',
                            '|',
                            'outdent', 'indent',
                            '-',
                            'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor',
                            'highlight',
                            '|',
                            'alignment',
                            '|',
                            'link', 'insertImage', 'insertTable', 'mediaEmbed', 'blockQuote',
                            'codeBlock', 'htmlEmbed',
                            '|',
                            'specialCharacters', 'horizontalLine', 'pageBreak',
                            '|',
                            'showBlocks', 'sourceEditing',
                            '|',
                            'findAndReplace', 'selectAll'
                        ],
                        shouldNotGroupWhenFull: true
                    },
                    heading: {
                        options: [{
                                model: 'paragraph',
                                title: 'Paragraph',
                                class: 'ck-heading_paragraph'
                            },
                            {
                                model: 'heading1',
                                view: 'h1',
                                title: 'Heading 1',
                                class: 'ck-heading_heading1'
                            },
                            {
                                model: 'heading2',
                                view: 'h2',
                                title: 'Heading 2',
                                class: 'ck-heading_heading2'
                            },
                            {
                                model: 'heading3',
                                view: 'h3',
                                title: 'Heading 3',
                                class: 'ck-heading_heading3'
                            },
                            {
                                model: 'heading4',
                                view: 'h4',
                                title: 'Heading 4',
                                class: 'ck-heading_heading4'
                            },
                            {
                                model: 'heading5',
                                view: 'h5',
                                title: 'Heading 5',
                                class: 'ck-heading_heading5'
                            },
                            {
                                model: 'heading6',
                                view: 'h6',
                                title: 'Heading 6',
                                class: 'ck-heading_heading6'
                            }
                        ]
                    },
                    fontFamily: {
                        options: [
                            'default',
                            'Arial, Helvetica, sans-serif',
                            'Courier New, Courier, monospace',
                            'Georgia, serif',
                            'Lucida Sans Unicode, Lucida Grande, sans-serif',
                            'Tahoma, Geneva, sans-serif',
                            'Times New Roman, Times, serif',
                            'Trebuchet MS, Helvetica, sans-serif',
                            'Verdana, Geneva, sans-serif'
                        ],
                        supportAllValues: true
                    },
                    fontSize: {
                        options: [10, 12, 14, 'default', 18, 20, 22, 24, 28, 32, 36],
                        supportAllValues: true
                    },
                    image: {
                        toolbar: [
                            'imageTextAlternative', 'toggleImageCaption',
                            '|',
                            'imageStyle:inline', 'imageStyle:wrapText', 'imageStyle:breakText',
                            '|',
                            'resizeImage'
                        ],
                        insert: {
                            integrations: ['upload', 'url']
                        }
                    },
                    table: {
                        contentToolbar: [
                            'tableColumn', 'tableRow', 'mergeTableCells',
                            'tableProperties', 'tableCellProperties',
                            'toggleTableCaption'
                        ]
                    },
                    list: {
                        properties: {
                            styles: true,
                            startIndex: true,
                            reversed: true
                        }
                    },
                    htmlSupport: {
                        allow: [{
                            name: /.*/,
                            attributes: true,
                            classes: true,
                            styles: true
                        }]
                    },
                    placeholder: '<?= lang('App.content') ?>...'
                })
                .then(function(editor) {
                    var wordCountWrapper = document.createElement('div');
                    wordCountWrapper.classList.add('ck-word-count-wrapper');
                    el.parentElement.appendChild(wordCountWrapper);
                    var wordCount = editor.plugins.get('WordCount');
                    wordCountWrapper.appendChild(wordCount.wordCountContainer);
                })
                .catch(function(error) {
                    console.error('CKEditor init error:', error);
                });
        });
    })();
    </script>

    <?= $this->renderSection('scripts') ?>
</body>

</html>