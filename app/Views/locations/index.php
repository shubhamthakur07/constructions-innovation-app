<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<?= view('partials/breadcrumb', [
    'breadcrumbs' => [
        ['label' => lang('App.home'), 'url' => base_url()],
        ['label' => 'Locations'],
    ],
    'siteSettings' => $siteSettings ?? [],
]) ?>

<div class="bg-light py-5">
    <div class="container">
        <h1 class="fw-bold text-center display-5 mb-5">Locations</h1>

        <div class="row g-4">
            <?php if (!empty($locations) && is_array($locations)): ?>
                <?php foreach ($locations as $location): ?>
                    <div class="col-12 col-md-6 col-lg-3">
                        <a href="<?= base_url('locations/' . url_title($location['name'], '-', true)) ?>" class="text-decoration-none">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 transition-hover">
                            <div class="d-flex align-items-center">
                                <div class="location-icon me-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="#8A2BE2" class="bi bi-geo-alt" viewBox="0 0 16 16">
                                        <path d="M12.166 8.94c-.524 1.062-1.234 2.12-1.96 3.07A32 32 0 0 1 8 14.58a32 32 0 0 1-2.206-2.57c-.726-.95-1.436-2.008-1.96-3.07C3.304 7.867 3 6.862 3 6a5 5 0 0 1 10 0c0 .862-.305 1.867-.834 2.94M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10"/>
                                        <path d="M8 8a2 2 0 1 1 0-4 2 2 0 0 1 0 4m0 1a3 3 0 1 0 0-6 3 3 0 0 0 0 6"/>
                                    </svg>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-semibold text-secondary">
                                         <?= esc($location['name']) ?>
                                    </h6>
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="lead text-center text-muted">No locations found at this time.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    /* Adding a subtle hover effect like a pro architect would */
    .transition-hover {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .transition-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
        cursor: pointer;
    }
</style>

<?= $this->endSection() ?>