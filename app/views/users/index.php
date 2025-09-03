<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Manage Users</h1>
  <a href="/users/create" class="btn btn-primary">Create User</a>
</div>

<form method="get" class="row g-2 mb-3">
  <div class="col-sm-3">
    <select name="role" class="form-select" onchange="this.form.submit()">
      <option value="">All roles</option>
      <?php foreach (["admin","preparer","client"] as $r): ?>
        <option value="<?= $r ?>" <?= ($role ?? '')===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-sm-4">
    <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" class="form-control" placeholder="Search by name or email">
  </div>
  <div class="col-auto">
    <button class="btn btn-outline-secondary">Search</button>
  </div>
</form>

<?php $items = $users['items'] ?? []; ?>
<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $u): ?>
        <tr>
          <td><?= (int)$u['id'] ?></td>
          <td><?= htmlspecialchars($u['name']) ?></td>
          <td><?= htmlspecialchars($u['email']) ?></td>
          <td><span class="badge bg-secondary"><?= ucfirst($u['role']) ?></span></td>
          <td>
            <a class="btn btn-sm btn-warning" href="/users/edit/<?= (int)$u['id'] ?>">Edit</a>
            <?php if ($u['id'] != ($this->user['id'] ?? 0)): ?>
              <a class="btn btn-sm btn-danger" href="/users/delete/<?= (int)$u['id'] ?>" onclick="return confirm('Delete this user?')">Delete</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php if (($users['last_page'] ?? 1) > 1): ?>
<nav class="mt-3">
  <ul class="pagination">
    <?php for ($i = 1; $i <= ($users['last_page'] ?? 1); $i++): ?>
      <li class="page-item <?= ($users['current_page'] ?? 1)===$i?'active':'' ?>">
        <a class="page-link" href="?page=<?= $i ?>&role=<?= urlencode($role ?? '') ?>&search=<?= urlencode($search ?? '') ?>"><?= $i ?></a>
      </li>
    <?php endfor; ?>
  </ul>
</nav>
<?php endif; ?>