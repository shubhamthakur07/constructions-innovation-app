<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<section class="position-relative py-5 text-white" style="background: url('<?= base_url('assets/images/hero-bg.jpg') ?>') center/cover no-repeat; min-height: 600px;">
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.3);"></div>

    <div class="container position-relative py-5">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="display-3 fw-bold mb-4 text-white">
                    Solar Installation & Battery Solution in <?= $locationName ?>, VIC
                </h1>
                <div class="d-flex gap-3 mb-4">
                    <img src="<?= base_url('assets/images/badge1.png') ?>" width="80" alt="40 Years">
                    <img src="<?= base_url('assets/images/badge2.png') ?>" width="80" alt="Approved Seller">
                </div>
                <p class="lead">Get a free quote today and see how much you can save in <?= $locationName ?>.</p>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 rounded-4 shadow-lg" style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px);">
                    <div class="card-body p-4 p-md-5">
                        <h2 class="h3 fw-bold mb-4 text-dark">Get a Quote</h2>

                        <form action="<?= base_url('locations/submit-quote') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="location_slug" value="<?= $slug ?>">

                            <div class="row g-3">
                                <div class="col-md-6 border-bottom">
                                    <input type="text" name="first_name" class="form-control border-0 bg-transparent px-0" placeholder="First Name*" required>
                                </div>
                                <div class="col-md-6 border-bottom">
                                    <input type="text" name="last_name" class="form-control border-0 bg-transparent px-0" placeholder="Last Name*" required>
                                </div>
                                <div class="col-md-6 border-bottom mt-4">
                                    <input type="email" name="email" class="form-control border-0 bg-transparent px-0" placeholder="Email*" required>
                                </div>
                                <div class="col-md-6 border-bottom mt-4">
                                    <input type="text" name="postcode" class="form-control border-0 bg-transparent px-0" placeholder="Postcode*" required>
                                </div>
                                <div class="col-12 border-bottom mt-4">
                                    <input type="tel" name="mobile" class="form-control border-0 bg-transparent px-0" placeholder="Mobile*" required>
                                </div>
                                <div class="col-12 mt-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="terms" required>
                                        <label class="form-check-label text-dark small" for="terms">
                                            I agree to the terms & conditions and privacy policy*
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-success w-100 rounded-pill py-3 fw-bold shadow-sm" style="background: #39e65d; border: none;">
                                        Submit
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($content)): ?>
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <?= $content ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $this->endSection() ?>