<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= esc($title) ?></h4>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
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

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 datatable" style="width:100%">
                <thead>
                    <tr>
                        <th><?= lang('App.name') ?></th>
                        <th><?= lang('App.email') ?></th>
                        <th><?= lang('App.subject') ?></th>
                        <th><?= lang('App.message') ?></th>
                        <th><?= lang('App.date') ?></th>
                        <th class="text-end"><?= lang('App.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($messages)): ?>
                        <?php foreach ($messages as $msg): ?>
                            <tr>
                                <td class="fw-medium">
                                    <?= esc($msg['name']) ?>
                                </td>
                                <td><a href="mailto:<?= esc($msg['email']) ?>" class="text-decoration-none">
                                        <?= esc($msg['email']) ?>
                                    </a></td>
                                <td>
                                    <?= esc($msg['subject']) ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-link text-dark p-0" data-bs-toggle="modal"
                                        data-bs-target="#msgModal<?= $msg['id'] ?>">
                                        <?= lang('App.view_content') ?>
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="msgModal<?= $msg['id'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><?= lang('App.message_from') ?>
                                                        <?= esc($msg['name']) ?>
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong><?= lang('App.subject') ?>:</strong>
                                                        <?= esc($msg['subject']) ?>
                                                    </p>
                                                    <hr>
                                                    <p class="text-break">
                                                        <?= nl2br(esc($msg['message'])) ?>
                                                    </p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal"><?= lang('App.close') ?></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?= date('M d, Y', strtotime($msg['created_at'])) ?>
                                </td>
                                <td class="text-end">
                                    <a href="<?= url_to('\App\Controllers\Admin\ContactMessages::delete', $msg['id']) ?>"
                                        class="btn btn-sm btn-outline-danger delete-item"><i class="fas fa-trash"></i>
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