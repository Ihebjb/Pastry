<h1 class="h3 mb-4">Admin Dashboard</h1>
<div class="row g-3 mb-4">
  <div class="col-sm-6 col-lg-3">
    <div class="card text-bg-light h-100">
      <div class="card-body">
        <div class="text-muted small">Total Orders</div>
        <div class="fs-4 fw-bold"><?= (int)($stats['total'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card text-bg-light h-100">
      <div class="card-body">
        <div class="text-muted small">Pending</div>
        <div class="fs-4 fw-bold"><?= (int)($stats['pending'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card text-bg-light h-100">
      <div class="card-body">
        <div class="text-muted small">In preparation</div>
        <div class="fs-4 fw-bold"><?= (int)($stats['in_preparation'] ?? 0) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card text-bg-light h-100">
      <div class="card-body">
        <div class="text-muted small">Completed</div>
        <div class="fs-4 fw-bold"><?= (int)($stats['completed'] ?? 0) ?></div>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header">Recent Orders</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>#</th><th>Client</th><th>Status</th><th>Created</th></tr></thead>
            <tbody>
              <?php foreach ($recentOrders as $o): ?>
                <tr>
                  <td><a href="/orders/<?= (int)$o['id'] ?>">#<?= (int)$o['id'] ?></a></td>
                  <td><?= htmlspecialchars($o['user_name'] ?? '') ?></td>
                  <td><span class="badge bg-secondary"><?= ucwords(str_replace('_',' ', $o['status'])) ?></span></td>
                  <td><?= htmlspecialchars($o['created_at'] ?? '') ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header">Low Stock</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Product</th><th class="text-end">Stock</th></tr></thead>
            <tbody>
              <?php foreach ($lowStockProducts as $p): ?>
                <tr>
                  <td><?= htmlspecialchars($p['name']) ?></td>
                  <td class="text-end"><?= (int)$p['stock_quantity'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>