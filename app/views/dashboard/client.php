<h1 class="h3 mb-4">Welcome back!</h1>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header">Recent Orders</div>
      <div class="card-body p-0">
        <?php if (empty($recentOrders)): ?>
          <div class="p-3 text-muted">No recent orders.</div>
        <?php else: ?>
        <div class="list-group list-group-flush">
          <?php foreach ($recentOrders as $o): ?>
            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="/orders/<?= (int)$o['id'] ?>">
              <span>#<?= (int)$o['id'] ?> — <?= htmlspecialchars($o['created_at']) ?></span>
              <span class="badge bg-secondary"><?= ucwords(str_replace('_',' ', $o['status'])) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header">Featured Products</div>
      <div class="card-body">
        <div class="row g-3">
          <?php foreach ($featuredProducts as $product): ?>
            <div class="col-12 col-sm-6">
              <div class="border rounded p-2">
                <div class="fw-semibold mb-1"><?= htmlspecialchars($product['name']) ?></div>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="text-muted">$<?= number_format($product['price'], 2) ?></span>
                  <form action="/cart/add" method="post" class="d-inline">
                    <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button class="btn btn-sm btn-primary">Add</button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>