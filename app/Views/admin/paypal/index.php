<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0"><?= esc($title) ?></h4>
        <p class="text-muted mb-0">
            <?= lang('App.paypal_transactions_subtitle') ?>
            <?php if (!empty($paypalMode)): ?>
                <span class="badge bg-<?= $paypalMode === 'live' ? 'success' : 'warning text-dark' ?> ms-2">
                    <?= strtoupper(esc($paypalMode)) ?>
                </span>
            <?php endif; ?>
        </p>
    </div>
</div>

<?php if (!empty($error)): ?>
<div class="alert alert-danger shadow-sm border-0 rounded-3">
    <div class="d-flex align-items-start">
        <i class="fas fa-exclamation-circle me-3 mt-1 fa-lg"></i>
        <div>
            <strong><?= lang('App.paypal_error_title') ?></strong>
            <p class="mb-0 mt-1"><?= esc($error) ?></p>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (!empty($warning)): ?>
<div class="alert alert-warning shadow-sm border-0 rounded-3">
    <i class="fas fa-info-circle me-2"></i> <?= esc($warning) ?>
</div>
<?php endif; ?>

<?php if ($configured): ?>
<!-- Date Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="get" class="row g-3 align-items-end" id="paypal-filter-form">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase text-muted"><?= lang('App.start_date') ?></label>
                <input type="date" name="start_date" id="pp-start-date" class="form-control"
                    value="<?= esc($startDate) ?>" max="<?= date('Y-m-d') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold text-uppercase text-muted"><?= lang('App.end_date') ?></label>
                <input type="date" name="end_date" id="pp-end-date" class="form-control"
                    value="<?= esc($endDate) ?>" max="<?= date('Y-m-d') ?>">
                <div class="invalid-feedback" id="pp-date-error"></div>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100" id="pp-filter-btn">
                    <i class="fas fa-filter me-1"></i> <?= lang('App.filter') ?>
                </button>
            </div>
            <div class="col-12">
                <small class="text-muted"><i class="fas fa-info-circle me-1"></i><?= lang('App.paypal_max_range_hint') ?></small>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('paypal-filter-form');
    var startInput = document.getElementById('pp-start-date');
    var endInput = document.getElementById('pp-end-date');
    var errorDiv = document.getElementById('pp-date-error');

    form.addEventListener('submit', function(e) {
        errorDiv.textContent = '';
        endInput.classList.remove('is-invalid');

        var start = new Date(startInput.value);
        var end = new Date(endInput.value);

        if (isNaN(start.getTime()) || isNaN(end.getTime())) {
            return; // let server handle empty values
        }

        if (start > end) {
            e.preventDefault();
            endInput.classList.add('is-invalid');
            errorDiv.textContent = '<?= lang('App.paypal_end_before_start') ?>';
            return;
        }

        var diffDays = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
        if (diffDays > 31) {
            e.preventDefault();
            endInput.classList.add('is-invalid');
            errorDiv.textContent = '<?= lang('App.paypal_max_31_days') ?>';
            return;
        }
    });
});
</script>

<!-- Transactions Table -->
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle" style="width:100%">
                <thead>
                    <tr>
                        <th><?= lang('App.transaction_id') ?></th>
                        <th><?= lang('App.date') ?></th>
                        <th><?= lang('App.payer') ?></th>
                        <th><?= lang('App.description_label') ?></th>
                        <th><?= lang('App.amount') ?></th>
                        <th><?= lang('App.status') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($transactions)): ?>
                        <?php foreach ($transactions as $txn): ?>
                            <?php
                                $info   = $txn['transaction_info'] ?? [];
                                $payer  = $txn['payer_info'] ?? [];
                                $cart   = $txn['cart_info'] ?? [];

                                $txnId    = $info['transaction_id'] ?? '—';
                                $txnDate  = !empty($info['transaction_initiation_date'])
                                    ? date('M d, Y H:i', strtotime($info['transaction_initiation_date']))
                                    : '—';
                                $amount   = isset($info['transaction_amount']['value'])
                                    ? number_format((float)$info['transaction_amount']['value'], 2)
                                    : '0.00';
                                $currency = $info['transaction_amount']['currency_code'] ?? '';
                                $payerName = trim(($payer['payer_name']['given_name'] ?? '') . ' ' . ($payer['payer_name']['surname'] ?? ''));
                                $payerEmail = $payer['email_address'] ?? '';
                                $status   = $info['transaction_status'] ?? '—';

                                // Try to get description from cart items or transaction subject
                                $description = $info['transaction_subject'] ?? '';
                                if (empty($description) && !empty($cart['item_details'])) {
                                    $description = $cart['item_details'][0]['item_name'] ?? '';
                                }
                                if (empty($description)) {
                                    $description = $info['transaction_note'] ?? '—';
                                }

                                // Badge color based on status
                                $statusBadge = match(strtoupper($status)) {
                                    'S' => 'success',   // Successful
                                    'P' => 'warning',   // Pending
                                    'D' => 'danger',    // Denied
                                    'V' => 'secondary', // Reversed
                                    'F' => 'danger',    // Failed / Refunded
                                    default => 'info',
                                };
                                $statusLabel = match(strtoupper($status)) {
                                    'S' => lang('App.paypal_status_success'),
                                    'P' => lang('App.paypal_status_pending'),
                                    'D' => lang('App.paypal_status_denied'),
                                    'V' => lang('App.paypal_status_reversed'),
                                    'F' => lang('App.paypal_status_failed'),
                                    default => $status,
                                };
                            ?>
                            <tr>
                                <td>
                                    <code class="small"><?= esc($txnId) ?></code>
                                </td>
                                <td class="text-nowrap small"><?= esc($txnDate) ?></td>
                                <td>
                                    <?php if ($payerName): ?>
                                        <div class="fw-medium"><?= esc($payerName) ?></div>
                                    <?php endif; ?>
                                    <?php if ($payerEmail): ?>
                                        <small class="text-muted"><?= esc($payerEmail) ?></small>
                                    <?php endif; ?>
                                    <?php if (!$payerName && !$payerEmail): ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="small"><?= esc(mb_strimwidth($description, 0, 60, '...')) ?></td>
                                <td class="fw-bold text-nowrap">
                                    <?= esc($amount) ?> <?= esc($currency) ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $statusBadge ?>">
                                        <?= esc($statusLabel) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>
