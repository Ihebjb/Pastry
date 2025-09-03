<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Orders</h1>
  <?php if ($this->user['role']==='admin'): ?>
    <a href="/orders/create" class="btn btn-primary">Create Order</a>
  <?php endif; ?>
</div>

<form method="get" class="row g-2 mb-3">
  <div class="col-md-3">
    <select name="status" class="form-select" onchange="this.form.submit()">
      <option value="">All statuses</option>
      <?php foreach (["pending","in_preparation","completed","cancelled"] as $s): ?>
        <option value="<?= $s ?>" <?= ($status ?? '')===$s?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>

<?php $items = $orders['items'] ?? []; ?>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>#</th>
        <?php if ($this->user['role']==='admin'): ?><th>Client</th><?php endif; ?>
        <th>Status</th>
        <th>Created</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $order): ?>
        <tr>
          <td>#<?= (int)$order['id'] ?></td>
          <?php if ($this->user['role']==='admin'): ?><td><?= htmlspecialchars($order['user_name'] ?? '') ?></td><?php endif; ?>
          <td><span class="badge bg-secondary"><?= ucwords(str_replace('_',' ', $order['status'])) ?></span></td>
          <td><?= htmlspecialchars($order['created_at'] ?? '') ?></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="/orders/<?= (int)$order['id'] ?>">View</a>
            <?php if (in_array($this->user['role'], ['admin','preparer'])): ?>
              <form action="/orders/<?= (int)$order['id'] ?>/status" method="post" class="d-inline">
                <select name="status" class="form-select form-select-sm d-inline w-auto">
                  <?php foreach (["pending","in_preparation","completed","cancelled"] as $s): ?>
                    <option value="<?= $s ?>" <?= $order['status']===$s?'selected':'' ?>><?= ucwords(str_replace('_',' ',$s)) ?></option>
                  <?php endforeach; ?>
                </select>
                <button class="btn btn-sm btn-success">Update</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php if (($orders['last_page'] ?? 1) > 1): ?>
<nav class="mt-3">
  <ul class="pagination">
    <?php for ($i = 1; $i <= ($orders['last_page'] ?? 1); $i++): ?>
      <li class="page-item <?= ($orders['current_page'] ?? 1)===$i?'active':'' ?>">
        <a class="page-link" href="?page=<?= $i ?>&status=<?= urlencode($status ?? '') ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>