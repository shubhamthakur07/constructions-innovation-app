<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Hero Header -->
<section class="py-4 bg-light border-bottom mb-2">
    <div class="container">
        <h1 class="fw-bold mb-1 fs-2"><?= lang('App.contact_us') ?></h1>
        <p class="text-muted mb-0"><?= lang('App.contact_page_lead') ?></p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-5">
        <!-- Left Column: Payment & Contact Info -->
        <div class="col-lg-5 order-2 order-lg-1">
            <!-- Payment Section -->
            <div class="card shadow-sm border-0 rounded-4 mb-4 overflow-hidden">
                <div class="card-header bg-info text-white p-4 border-0">
                    <h3 class="fw-bold mb-0 text-uppercase fs-5"><i class="fas fa-wallet me-2"></i> Paiement échelonné</h3>
                </div>
                <div class="card-body p-4 bg-white">
                    <p class="text-muted mb-3">
                        Maintenant, avec Alliance Partners International, vous pouvez payer votre projet de rénovation
                        et de construction en plusieurs fois.
                    </p>

                    <?php if (!empty($paypalClientId)): ?>
                    <!-- Amount input -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Montant
                            (<?= esc($paypalCurrency) ?>)
                            <span class="text-danger">*</span></label>
                        <input type="number" id="paypal-amount" class="form-control bg-light border-0 py-3" min="1"
                            step="0.01" placeholder="Ex : 500.00" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Description</label>
                        <input type="text" id="paypal-description" class="form-control bg-light border-0 py-3"
                            maxlength="127" placeholder="Ex : Acompte rénovation salle de bain">
                    </div>

                    <!-- PayPal Buttons rendered by JS SDK -->
                    <div id="paypal-button-container" class="mb-3"></div>

                    <!-- Card Fields (Advanced Checkout v2) -->
                    <div id="card-form" class="mb-3">
                        <hr class="my-3">
                        <p class="small fw-bold text-uppercase text-muted mb-2">
                            <i class="fas fa-credit-card me-1"></i> Payer par carte bancaire
                        </p>
                        <div id="card-name-field-container" class="mb-2"></div>
                        <div id="card-number-field-container" class="mb-2"></div>
                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <div id="card-expiry-field-container"></div>
                            </div>
                            <div class="col-6">
                                <div id="card-cvv-field-container"></div>
                            </div>
                        </div>
                        <button type="button" id="card-field-submit-button"
                            class="btn btn-info text-white fw-bold py-2 px-4 w-100 rounded-3 mt-2">
                            <span class="btn-text"><i class="fas fa-lock me-1"></i> Payer par carte</span>
                            <span class="btn-loader d-none"><i class="fas fa-circle-notch fa-spin me-1"></i>
                                Traitement...</span>
                        </button>
                    </div>

                    <div id="paypal-result-message" class="small text-center"></div>
                    <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Le paiement en ligne n'est pas disponible pour le moment.
                    </div>
                    <?php endif; ?>

                    <div class="d-flex justify-content-center gap-3 text-muted opacity-75 mt-3">
                        <i class="fab fa-cc-paypal fa-2x"></i>
                        <i class="fab fa-cc-visa fa-2x"></i>
                        <i class="fab fa-cc-mastercard fa-2x"></i>
                        <i class="fab fa-cc-amex fa-2x"></i>
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="card shadow-sm border-0 rounded-4 bg-primary text-white overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                            <i class="fas fa-phone-alt fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-uppercase fw-bold mb-1 opacity-75">Téléphone :</h6>
                            <h5 class="mb-0 fw-bold">+33 1 70 23 60 49</h5>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="bg-white bg-opacity-25 rounded-circle p-3 me-3">
                            <i class="fas fa-map-marker-alt fa-lg"></i>
                        </div>
                        <div>
                            <h6 class="text-uppercase fw-bold mb-1 opacity-75">Adresse :</h6>
                            <a href="https://www.google.com/maps/dir//Alliance+Partners+International+Entreprise+de+construction+et+r%C3%A9novation+14+Av.+de+Corbera+75012+Paris+France/@48.8667474,2.367897,17z/data=!4m5!4m4!1m0!1m2!1m1!1s0x47e673e09912b8af:0x97546c9002a15011"
                                target="_blank" rel="noopener noreferrer" class="text-white text-decoration-none">
                                <h5 class="mb-0 fw-bold">14 Avenue de Corbera<br>75012 Paris</h5>
                            </a>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="https://www.google.com/maps/dir//Alliance+Partners+International+Entreprise+de+construction+et+r%C3%A9novation+14+Av.+de+Corbera+75012+Paris+France/@48.8667474,2.367897,17z/data=!4m5!4m4!1m0!1m2!1m1!1s0x47e673e09912b8af:0x97546c9002a15011"
                            target="_blank" rel="noopener noreferrer"
                            class="btn btn-light text-primary fw-bold w-100 rounded-pill">
                            <i class="fas fa-directions me-2"></i>Obtenir l'itinéraire
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Contact Form -->
        <div class="col-lg-7 order-1 order-lg-2">
            <div class="bg-white p-4 p-lg-5 rounded-4 shadow-sm h-100">
                <h2 class="fw-bold text-uppercase mb-3 fs-4">Vous avez une question ? Un projet de travaux ? Besoin d'un devis ?</h2>
                <p class="text-muted mb-5">Envoyez-nous un message, nous vous répondrons rapidement. Devis offert, sans
                    engagement.</p>

                <?php /* Flash messages removed — AJAX + SweetAlert2 handles feedback */ ?>

                <form id="contact-form" class="contact-ajax-form">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase text-muted">Nom <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-light border-0 py-3" name="nom"
                                placeholder="Ex : Dupon" value="<?= old('nom') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase text-muted">Prénom <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control bg-light border-0 py-3" name="prenom"
                                placeholder="Ex : Nathalie" value="<?= old('prenom') ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-muted">Adresse</label>
                        <input type="text" class="form-control bg-light border-0 py-3" name="adresse"
                            placeholder="Ex : 10 rue Jean Jaurès" value="<?= old('adresse') ?>">
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold text-uppercase text-muted">Code Postal</label>
                            <input type="text" class="form-control bg-light border-0 py-3" name="cp"
                                placeholder="Ex : 75012" value="<?= old('cp') ?>">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold text-uppercase text-muted">Ville</label>
                            <input type="text" class="form-control bg-light border-0 py-3" name="ville"
                                placeholder="Ex : Paris" value="<?= old('ville') ?>">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase text-muted">E-mail <span
                                    class="text-danger">*</span></label>
                            <input type="email" class="form-control bg-light border-0 py-3" name="email"
                                placeholder="Ex : john@gmail.com" value="<?= old('email') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-uppercase text-muted">Téléphone</label>
                            <input type="tel" class="form-control bg-light border-0 py-3" name="telephone"
                                placeholder="Ex : +33 6 12 34 56 78" value="<?= old('telephone') ?>">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-uppercase text-muted">Descriptif du projet <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control bg-light border-0" name="message" rows="4"
                            placeholder="Ex : Aménagement de comble, création d’une véranda, rénovation d’une salle de bain"
                            required><?= old('message') ?></textarea>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="newsletter" id="newsletter" value="1"
                            <?= old('newsletter') ? 'checked' : '' ?>>
                        <label class="form-check-label text-muted small" for="newsletter">
                            <strong>J'ACCEPTE DE RECEVOIR LA NEWSLETTER</strong><br>
                            Recevez chaque mois la newsletter d'Alliance Partners International sur différentes
                            thématiques : décoration, extension, aménagement des combles.
                        </label>
                    </div>

                    <?php if (!empty($turnstileSiteKey)): ?>
                    <div class="mb-3">
                        <div class="cf-turnstile" data-sitekey="<?= esc($turnstileSiteKey, 'attr') ?>" data-theme="light"></div>
                    </div>
                    <?php endif; ?>

                    <button type="submit" id="contact-submit-btn"
                        class="btn btn-info text-white fw-bold py-3 px-5 w-100 text-uppercase rounded-3 shadow-sm hover-shadow">
                        <span class="btn-text">Envoyer</span>
                        <span class="btn-loader d-none"><i class="fas fa-circle-notch fa-spin me-2"></i> Envoi en
                            cours...</span>
                    </button>

                    <p class="mt-4 small text-muted fst-italic">
                        <strong class="text-dark">*Mentions obligatoires</strong><br>
                        Vos données personnelles : Vous disposez d’un droit d’accès, de modification, de rectification
                        et de suppression des données qui vous concernent (art. 34 de la loi Informatique et Libertés).
                        Nous ne partageons, ne louons ni ne vendons notre liste d’abonnés.
                    </p>
                </form>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="row justify-content-center mt-5 pt-4">
        <div class="col-lg-12">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <?php if (!empty($mapboxAccessToken)): ?>
                    <link href="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.css" rel="stylesheet">
                    <div id="contact-map" data-token="<?= esc($mapboxAccessToken, 'attr') ?>"
                        data-lat="<?= esc($siteSettings['map_lat'] ?? '48.8448', 'attr') ?>"
                        data-lng="<?= esc($siteSettings['map_lng'] ?? '2.3735', 'attr') ?>"
                        data-popup-name="<?= esc($siteSettings['org_name'] ?? $siteSettings['site_name'] ?? '', 'attr') ?>"
                        data-popup-address="<?= esc($siteSettings['site_address'] ?? '', 'attr') ?>">
                    </div>
                    <script src="https://api.mapbox.com/mapbox-gl-js/v2.14.1/mapbox-gl.js"></script>
                    <script src="<?= asset_url('assets/website/js/contact-map.js') ?>"></script>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if (!empty($paypalClientId)): ?>
<!-- PayPal JS SDK — Advanced Checkout with CardFields v2 -->
<script
    src="https://www.paypal.com/sdk/js?client-id=<?= esc($paypalClientId, 'url') ?>&currency=<?= esc($paypalCurrency, 'url') ?>&intent=capture&components=buttons,card-fields&disable-funding=venmo">
</script>
<script>
// Set PayPal API URLs as data attributes for external JS
document.addEventListener('DOMContentLoaded', function() {
    var container = document.getElementById('paypal-button-container');
    if (container) {
        container.setAttribute('data-create-url', '<?= base_url("paypal/create-order") ?>');
        container.setAttribute('data-capture-url', '<?= base_url("paypal/capture-order") ?>');
    }
});
</script>
<script src="<?= asset_url('assets/website/js/paypal-checkout.js') ?>" defer></script>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('ldJson') ?>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "ContactPage",
    "name": "<?= esc($title ?? 'Contact Us') ?>",
    "url": "<?= current_url() ?>",
    "mainEntity": {
        "@type": "LocalBusiness",
        "name": "<?= esc($siteSettings['org_name'] ?? $siteSettings['site_name'] ?? '') ?>",
        "telephone": "<?= esc($siteSettings['site_phone'] ?? '') ?>",
        "email": "<?= esc($siteSettings['site_email'] ?? '') ?>"
        <?php if (!empty($siteSettings['site_address'])): ?>,
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?= esc($siteSettings['site_address'] ?? '') ?>"
        }
        <?php endif; ?>
    }
}
</script>
<?= $this->endSection() ?>