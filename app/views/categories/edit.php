<?php
$pageTitle = $pageTitle ?? 'Edit Category';
$errors = $errors ?? [];
$data = $data ?? $category ?? [];
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800"><?= htmlspecialchars($pageTitle) ?></h1>
    <a href="/categories" class="d-none d-sm-inline-block btn btn-sm btn-secondary shadow-sm">
        <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Categories
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit Category</h6>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name">Category Name</label>
                        <input type="text" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" 
                               id="name" name="name" value="<?= htmlspecialchars($data['name'] ?? '') ?>" required>
                        <?php if (isset($errors['name'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" class="form-control <?= isset($errors['sort_order']) ? 'is-invalid' : '' ?>" 
                               id="sort_order" name="sort_order" value="<?= htmlspecialchars($data['sort_order'] ?? 0) ?>">
                        <?php if (isset($errors['sort_order'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['sort_order']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" 
                          id="description" name="description" rows="4" required><?= htmlspecialchars($data['description'] ?? '') ?></textarea>
                <?php if (isset($errors['description'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['description']) ?></div>
                <?php endif; ?>
            </div>

            <?php if (!empty($data['image_url'])): ?>
                <div class="form-group">
                    <label>Current Image</label>
                    <div>
                        <img src="<?= htmlspecialchars($data['image_url']) ?>" alt="<?= htmlspecialchars($data['name'] ?? '') ?>" 
                             style="max-width: 200px; max-height: 200px; object-fit: cover;">
                    </div>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="image">Category Image</label>
                <input type="file" class="form-control-file <?= isset($errors['image']) ? 'is-invalid' : '' ?>" 
                       id="image" name="image" accept="image/*">
                <?php if (isset($errors['image'])): ?>
                    <div class="invalid-feedback"><?= htmlspecialchars($errors['image']) ?></div>
                <?php endif; ?>
                <small class="form-text text-muted">Allowed formats: JPG, JPEG, PNG, GIF, WebP. Leave empty to keep current image.</small>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" 
                           <?= ($data['is_active'] ?? false) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>

            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="/categories" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
