<h1 class="h3 mb-4">Preparer Dashboard</h1>
<div class="row g-4">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header">Pending Orders</div>
      <div class="card-body p-0">
        <div class="list-group list-group-flush">
          <?php foreach ($pendingOrders as $o): ?>
            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="/orders/<?= (int)$o['id'] ?>">
              <span>#<?= (int)$o['id'] ?> — <?= htmlspecialchars($o['created_at']) ?></span>
              <span class="badge bg-secondary">Pending</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-header">In Preparation</div>
      <div class="card-body p-0">
        <div class="list-group list-group-flush">
          <?php foreach ($inPreparationOrders as $o): ?>
            <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center" href="/orders/<?= (int)$o['id'] ?>">
              <span>#<?= (int)$o['id'] ?> — <?= htmlspecialchars($o['created_at']) ?></span>
              <span class="badge bg-warning text-dark">In Preparation</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>