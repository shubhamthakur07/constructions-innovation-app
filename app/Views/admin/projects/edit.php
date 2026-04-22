<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <?= esc($title) ?>
                    </h5>
                    <a href="<?= url_to('Admin\Projects::index') ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> <?= lang('App.back_to_list') ?>
                    </a>
                </div>
            </div>
            <div class="card-body p-4">

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li>
                                    <?= esc($error) ?>
                                </li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= url_to('Admin\Projects::update', $project['id']) ?>" method="post"
                    enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label"><?= lang('App.project_title') ?> <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="<?= old('title', $project['title']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="slug" class="form-label"><?= lang('App.slug') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-link"></i></span>
                                    <input type="text" class="form-control" id="slug" name="slug"
                                        value="<?= old('slug', $project['slug']) ?>" placeholder="auto-generated-from-title">
                                </div>
                                <small class="text-muted"><?= lang('App.slug_help') ?></small>
                            </div>

                            <div class="mb-3">
                                <label for="content" class="form-label"><?= lang('App.content') ?> <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control ckeditor" id="content" name="content"
                                    rows="10"><?= old('content', $project['content']) ?></textarea>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card bg-light mb-3">
                                <div class="card-body">
                                    <h6 class="card-title text-muted text-uppercase mb-3" style="font-size: 0.8rem;">
                                        <?= lang('App.publishing') ?>
                                    </h6>

                                    <div class="mb-3">
                                        <label for="status" class="form-label"><?= lang('App.status') ?></label>
                                        <select class="form-select" id="status" name="status">
                                            <option value="draft" <?= old('status', $project['status']) == 'draft' ? 'selected' : '' ?>><?= lang('App.draft') ?></option>
                                            <option value="published" <?= old('status', $project['status']) == 'published' ? 'selected' : '' ?>><?= lang('App.published') ?></option>
                                        </select>
                                    </div>

                                    <div class="bm-3">
                                        <label for="image" class="form-label"><?= lang('App.featured_image') ?></label>
                                        <?php if ($project['image']): ?>
                                            <div class="mb-2">
                                                <img src="<?= base_url($project['image']) ?>" class="img-fluid rounded"
                                                    alt="Current Image">
                                            </div>
                                        <?php endif; ?>
                                        <input class="form-control" type="file" id="image" name="image"
                                            accept="image/*">
                                        <small class="text-muted"><?= lang('App.recommended_size') ?>: 1200x630.
                                            <?= lang('App.leave_empty_to_keep') ?></small>
                                    </div>
                                </div>
                            </div>

                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted text-uppercase mb-3" style="font-size: 0.8rem;">
                                        <?= lang('App.seo_settings') ?></h6>

                                    <div class="mb-3">
                                        <label for="seo_title" class="form-label"><?= lang('App.seo_title') ?></label>
                                        <input type="text" class="form-control" id="seo_title" name="seo_title"
                                            value="<?= old('seo_title', $project['seo_title']) ?>">
                                    </div>

                                    <div class="mb-3">
                                        <label for="seo_desc"
                                            class="form-label"><?= lang('App.seo_description') ?></label>
                                        <textarea class="form-control" id="seo_desc" name="seo_desc"
                                            rows="3"><?= old('seo_desc', $project['seo_desc']) ?></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-save me-2"></i> <?= lang('App.update_project') ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

