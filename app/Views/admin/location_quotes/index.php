<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Get a Quote Requests</h4>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="quotesTable">
                <thead class="bg-light">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="py-3">Location</th>
                        <th class="py-3">Name</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Postcode</th>
                        <th class="py-3">Mobile</th>
                        <th class="py-3">Status</th>
                        <th class="py-3">Date</th>
                        <th class="py-3 text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($quotes)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                No quote requests found.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($quotes as $quote): ?>
                            <tr>
                                <td class="px-4"><?= $quote['id'] ?></td>
                                <td><code><?= esc($quote['location_slug']) ?></code></td>
                                <td><?= esc($quote['first_name']) ?> <?= esc($quote['last_name']) ?></td>
                                <td><a href="mailto:<?= esc($quote['email']) ?>"><?= esc($quote['email']) ?></a></td>
                                <td><?= esc($quote['postcode']) ?></td>
                                <td><?= esc($quote['mobile']) ?></td>
                                <td>
                                    <form action="<?= url_to('Admin\LocationQuotes::updateStatus', $quote['id']) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <select name="status" class="form-select form-select-sm status-select" onchange="this.form.submit()" style="width: auto;">
                                            <option value="new" <?= $quote['status'] == 'new' ? 'selected' : '' ?>>New</option>
                                            <option value="contacted" <?= $quote['status'] == 'contacted' ? 'selected' : '' ?>>Contacted</option>
                                            <option value="completed" <?= $quote['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                            <option value="spam" <?= $quote['status'] == 'spam' ? 'selected' : '' ?>>Spam</option>
                                        </select>
                                    </form>
                                </td>
                                <td><?= date('M d, Y', strtotime($quote['created_at'])) ?></td>
                                <td class="text-end px-4">
                                    <a href="mailto:<?= esc($quote['email']) ?>" class="btn btn-sm btn-outline-primary" title="Reply">
                                        <i class="fas fa-envelope"></i>
                                    </a>
                                    <a href="<?= url_to('Admin\LocationQuotes::delete', $quote['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this quote?')" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>