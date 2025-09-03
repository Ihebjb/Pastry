<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Manage Products</h1>
  <?php if ($this->user && $this->user['role']==='admin'): ?>
    <a href="/products/create" class="btn btn-primary">Create Product</a>
  <?php endif; ?>
</div>

<form method="get" class="row g-2 mb-3">
  <div class="col-sm-6 col-md-4">
    <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" class="form-control" placeholder="Search by name or description">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary">Search</button>
  </div>
</form>

<?php $items = $products['items'] ?? []; ?>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Image</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $product): ?>
        <tr>
          <td><?= (int)$product['id'] ?></td>
          <td>
            <?php if (!empty($product['image_url'])): ?>
              <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
            <?php else: ?>
              <div style="width: 50px; height: 50px; background-color: #f8f9fa;" class="rounded d-flex align-items-center justify-content-center">
                <i class="fas fa-image text-muted"></i>
              </div>
            <?php endif; ?>
          </td>
          <td><a href="/products/<?= (int)$product['id'] ?>"><?= htmlspecialchars($product['name']) ?></a></td>
          <td><?= htmlspecialchars($product['category_name'] ?? 'No Category') ?></td>
          <td>$<?= number_format($product['price'], 2) ?></td>
          <td>
            <span class="badge badge-<?= $product['stock_quantity'] <= 10 ? 'danger' : 'success' ?>">
              <?= (int)$product['stock_quantity'] ?>
            </span>
          </td>
          <td>
            <span class="badge badge-<?= $product['is_active'] ? 'success' : 'secondary' ?>">
              <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
            </span>
            <?php if ($product['is_featured']): ?>
              <span class="badge badge-primary">Featured</span>
            <?php endif; ?>
          </td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="/products/<?= (int)$product['id'] ?>">View</a>
            <?php if ($this->user['role']==='admin'): ?>
              <a class="btn btn-sm btn-warning" href="/products/edit/<?= (int)$product['id'] ?>">Edit</a>
              <a class="btn btn-sm btn-danger" href="/products/delete/<?= (int)$product['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php if (($products['last_page'] ?? 1) > 1): ?>
<nav class="mt-3">
  <ul class="pagination">
    <?php for ($i = 1; $i <= ($products['last_page'] ?? 1); $i++): ?>
      <li class="page-item <?= ($products['current_page'] ?? 1)===$i?'active':'' ?>">
        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search ?? '') ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>