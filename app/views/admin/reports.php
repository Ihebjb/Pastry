<h1 class="h3 mb-4">Reports</h1>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">Order Stats</div>
      <div class="card-body">
        <ul class="list-group list-group-flush">
          <li class="list-group-item d-flex justify-content-between align-items-center">Total <span class="badge bg-secondary"><?= (int)($orderStats['total'] ?? 0) ?></span></li>
          <li class="list-group-item d-flex justify-content-between align-items-center">Pending <span class="badge bg-secondary"><?= (int)($orderStats['pending'] ?? 0) ?></span></li>
          <li class="list-group-item d-flex justify-content-between align-items-center">In Preparation <span class="badge bg-secondary"><?= (int)($orderStats['in_preparation'] ?? 0) ?></span></li>
          <li class="list-group-item d-flex justify-content-between align-items-center">Completed <span class="badge bg-secondary"><?= (int)($orderStats['completed'] ?? 0) ?></span></li>
          <li class="list-group-item d-flex justify-content-between align-items-center">Cancelled <span class="badge bg-secondary"><?= (int)($orderStats['cancelled'] ?? 0) ?></span></li>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header">Popular Products</div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead><tr><th>Product</th><th class="text-end">Ordered</th></tr></thead>
            <tbody>
              <?php foreach ($popularProducts as $p): ?>
                <tr>
                  <td><?= htmlspecialchars($p['name']) ?></td>
                  <td class="text-end"><?= (int)$p['total_ordered'] ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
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

