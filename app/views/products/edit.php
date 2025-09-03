<h1 class="h3">Edit Product</h1>
<form method="post" enctype="multipart/form-data" class="row g-3 mt-2">
  <div class="col-md-6">
    <label class="form-label">Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($data['name'] ?? $product['name'] ?? '') ?>" class="form-control <?= !empty($errors['name'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div><?php endif; ?>
  </div>
  <div class="col-12">
    <label class="form-label">Description</label>
    <textarea name="description" rows="4" class="form-control <?= !empty($errors['description'])?'is-invalid':'' ?>"><?= htmlspecialchars($data['description'] ?? $product['description'] ?? '') ?></textarea>
    <?php if (!empty($errors['description'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['description']) ?></div><?php endif; ?>
  </div>
  <div class="col-md-4">
    <label class="form-label">Price</label>
    <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($data['price'] ?? $product['price'] ?? '') ?>" class="form-control <?= !empty($errors['price'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['price'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['price']) ?></div><?php endif; ?>
  </div>
  <div class="col-md-4">
    <label class="form-label">Stock Quantity</label>
    <input type="number" name="stock_quantity" value="<?= htmlspecialchars($data['stock_quantity'] ?? $product['stock_quantity'] ?? '') ?>" class="form-control <?= !empty($errors['stock_quantity'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['stock_quantity'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['stock_quantity']) ?></div><?php endif; ?>
  </div>
  <div class="col-md-4">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-control <?= !empty($errors['category_id'])?'is-invalid':'' ?>">
      <option value="">Select Category</option>
      <?php foreach (($categories ?? []) as $id => $name): ?>
        <option value="<?= $id ?>" <?= ($data['category_id'] ?? $product['category_id'] ?? '') == $id ? 'selected' : '' ?>><?= htmlspecialchars($name) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (!empty($errors['category_id'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['category_id']) ?></div><?php endif; ?>
  </div>
  
  <?php if (!empty($product['image_url'])): ?>
  <div class="col-12">
    <label class="form-label">Current Image</label>
    <div class="mb-2">
      <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="max-width: 200px; max-height: 200px; object-fit: cover;" class="img-thumbnail">
    </div>
  </div>
  <?php endif; ?>
  
  <div class="col-12">
    <label class="form-label">Product Image <?= !empty($product['image_url']) ? '(Upload new to replace current)' : '' ?></label>
    <input type="file" name="image" accept="image/*" class="form-control <?= !empty($errors['image'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['image'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['image']) ?></div><?php endif; ?>
    <small class="form-text text-muted">Allowed formats: JPG, JPEG, PNG, GIF, WebP</small>
  </div>
  <div class="col-md-6">
    <div class="form-check">
      <input type="checkbox" name="is_featured" value="1" class="form-check-input" <?= ($data['is_featured'] ?? $product['is_featured'] ?? false) ? 'checked' : '' ?>>
      <label class="form-check-label">Featured Product</label>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-check">
      <input type="checkbox" name="is_active" value="1" class="form-check-input" <?= ($data['is_active'] ?? $product['is_active'] ?? true) ? 'checked' : '' ?>>
      <label class="form-check-label">Active</label>
    </div>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Save</button>
    <a href="/products" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>