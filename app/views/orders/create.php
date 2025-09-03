<h1 class="h3 mb-3">Create Order</h1>
<form method="post">
  <div class="mb-3">
    <label class="form-label">Client</label>
    <select name="user_id" class="form-select" required>
      <?php foreach ($users as $u): ?>
        <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['name']) ?> (<?= htmlspecialchars($u['email']) ?>)</option>
      <?php endforeach; ?>
    </select>
  </div>

  <div class="mb-3">
    <label class="form-label">Products</label>
    <div class="row g-2">
      <?php foreach ($products as $p): ?>
        <div class="col-md-6">
          <div class="border rounded p-2 d-flex align-items-center justify-content-between">
            <div>
              <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
              <div class="text-muted small">$<?= number_format($p['price'], 2) ?> — stock <?= (int)$p['stock_quantity'] ?></div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <input type="hidden" name="product_ids[]" value="<?= (int)$p['id'] ?>">
              <input type="number" name="quantities[]" min="0" max="<?= (int)$p['stock_quantity'] ?>" value="0" class="form-control" style="width:100px">
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="mt-3">
    <button class="btn btn-primary">Create Order</button>
    <a href="/orders" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>