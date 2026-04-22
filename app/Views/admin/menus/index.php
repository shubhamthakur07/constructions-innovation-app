<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <h4 class="fw-bold mb-0"><?= lang('App.menu_management') ?></h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
        <i class="fas fa-plus me-2"></i><?= lang('App.add_new_item') ?>
    </button>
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

<!-- Menu Items Table -->
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover datatable align-middle" style="width:100%">
                <thead>
                    <tr>
                        <th><?= lang('App.title') ?></th>
                        <th><?= lang('App.url') ?></th>
                        <th><?= lang('App.parent') ?></th>
                        <th><?= lang('App.type') ?></th>
                        <th><?= lang('App.target') ?></th>
                        <th><?= lang('App.position_order') ?></th>
                        <th><?= lang('App.status') ?></th>
                        <th width="120"><?= lang('App.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($menuItems)): ?>
                        <?php foreach ($menuItems as $item): ?>
                            <tr>
                                <td class="fw-bold">
                                    <?php if (!empty($item['parent_id'])): ?>
                                        <span class="text-muted me-1">↳</span>
                                    <?php endif; ?>
                                    <?= esc($item['title']) ?>
                                </td>
                                <td>
                                    <small class="text-muted font-monospace"><?= esc($item['url']) ?></small>
                                </td>
                                <td>
                                    <?php
                                    $parentName = '—';
                                    if (!empty($item['parent_id'])) {
                                        foreach ($menuItems as $mi) {
                                            if ($mi['id'] == $item['parent_id']) {
                                                $parentName = esc($mi['title']);
                                                break;
                                            }
                                        }
                                    }
                                    ?>
                                    <small class="text-muted"><?= $parentName ?></small>
                                </td>
                                <td>
                                    <?php if ($item['type'] === 'button'): ?>
                                        <span class="badge bg-primary"><?= lang('App.button_cta') ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= lang('App.standard_link') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($item['target']) ?>
                                </td>
                                <td>
                                    <?= esc($item['position']) ?>
                                </td>
                                <td>
                                    <?php if ($item['is_active']): ?>
                                        <span class="badge bg-success"><?= lang('App.active') ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-danger"><?= lang('App.inactive') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal"
                                        data-bs-target="#editModal<?= $item['id'] ?>">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="<?= url_to('App\Controllers\Admin\Menus::delete', $item['id']) ?>"
                                        class="btn btn-sm btn-outline-danger delete-item"
                                        data-message="<?= lang('App.confirm_delete') ?>">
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

<!-- Edit Modals (outside the table to avoid DataTables conflicts) -->
<?php if (!empty($menuItems)): ?>
    <?php foreach ($menuItems as $item): ?>
        <div class="modal fade" id="editModal<?= $item['id'] ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><?= lang('App.edit_menu_item') ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="<?= url_to('App\Controllers\Admin\Menus::update', $item['id']) ?>"
                        method="post">
                        <?= csrf_field() ?>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label"><?= lang('App.parent_menu') ?></label>
                                <select class="form-select" name="parent_id">
                                    <option value=""><?= lang('App.none_top_level') ?></option>
                                    <?php foreach ($parentItems as $pi): ?>
                                        <?php if ($pi['id'] != $item['id']): ?>
                                        <option value="<?= $pi['id'] ?>" <?= ($item['parent_id'] == $pi['id']) ? 'selected' : '' ?>><?= esc($pi['title']) ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?= lang('App.title') ?></label>
                                <input type="text" class="form-control" name="title"
                                    value="<?= esc($item['title']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label"><?= lang('App.url') ?> (e.g., 'contact' or
                                    'https://google.com')</label>
                                <input type="text" class="form-control" name="url"
                                    value="<?= esc($item['url']) ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><?= lang('App.type') ?></label>
                                    <select class="form-select" name="type">
                                        <option value="link" <?= $item['type'] == 'link' ? 'selected' : '' ?>><?= lang('App.standard_link') ?></option>
                                        <option value="button" <?= $item['type'] == 'button' ? 'selected' : '' ?>><?= lang('App.button_cta') ?></option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><?= lang('App.target') ?></label>
                                    <select class="form-select" name="target">
                                        <option value="_self" <?= $item['target'] == '_self' ? 'selected' : '' ?>><?= lang('App.same_tab') ?></option>
                                        <option value="_blank" <?= $item['target'] == '_blank' ? 'selected' : '' ?>><?= lang('App.new_tab') ?></option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label"><?= lang('App.position_order') ?></label>
                                    <input type="number" class="form-control" name="position"
                                        value="<?= esc($item['position']) ?>">
                                </div>
                                <div class="col-md-6 mb-3 pt-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" name="is_active"
                                            id="editSwitch<?= $item['id'] ?>" <?= $item['is_active'] ? 'checked' : '' ?>>
                                        <label class="form-check-label"
                                            for="editSwitch<?= $item['id'] ?>"><?= lang('App.active') ?></label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal"><?= lang('App.cancel') ?></button>
                            <button type="submit"
                                class="btn btn-primary"><?= lang('App.save_changes') ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<!-- Add Modal -->
<div class="modal fade" id="addItemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= lang('App.add_new_item') ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= url_to('App\Controllers\Admin\Menus::store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label"><?= lang('App.parent_menu') ?></label>
                        <select class="form-select" name="parent_id">
                            <option value=""><?= lang('App.none_top_level') ?></option>
                            <?php if (!empty($parentItems)): ?>
                                <?php foreach ($parentItems as $pi): ?>
                                    <option value="<?= $pi['id'] ?>"><?= esc($pi['title']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('App.title') ?></label>
                        <input type="text" class="form-control" name="title" placeholder="Home" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><?= lang('App.url') ?></label>
                        <input type="text" class="form-control" name="url" placeholder="e.g. contact" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><?= lang('App.type') ?></label>
                            <select class="form-select" name="type">
                                <option value="link"><?= lang('App.standard_link') ?></option>
                                <option value="button"><?= lang('App.button_cta') ?></option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><?= lang('App.target') ?></label>
                            <select class="form-select" name="target">
                                <option value="_self"><?= lang('App.same_tab') ?></option>
                                <option value="_blank"><?= lang('App.new_tab') ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><?= lang('App.position_order') ?></label>
                            <input type="number" class="form-control" name="position" value="0">
                        </div>
                        <div class="col-md-6 mb-3 pt-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_active" id="addSwitch" checked>
                                <label class="form-check-label" for="addSwitch"><?= lang('App.active') ?></label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal"><?= lang('App.cancel') ?></button>
                    <button type="submit" class="btn btn-primary"><?= lang('App.create_item') ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>