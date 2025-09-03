<?php
$pageTitle = 'User Management';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">User Management</h1>
    <div>
        <a href="/users/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Add User
        </a>
    </div>
</div>

<!-- Filter Options -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Users</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row">
            <div class="col-md-4">
                <label for="role">Role:</label>
                <select name="role" id="role" class="form-control">
                    <option value="">All Roles</option>
                    <option value="admin" <?= ($role === 'admin') ? 'selected' : '' ?>>Admin</option>
                    <option value="preparer" <?= ($role === 'preparer') ? 'selected' : '' ?>>Preparer</option>
                    <option value="client" <?= ($role === 'client') ? 'selected' : '' ?>>Client</option>
                </select>
            </div>
            <div class="col-md-4">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary form-control">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Users</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users['items'] as $user): ?>
                    <tr>
                        <td><?= $user['id'] ?></td>
                        <td><?= htmlspecialchars($user['name']) ?></td>
                        <td><?= htmlspecialchars($user['email']) ?></td>
                        <td>
                            <span class="badge badge-<?= 
                                $user['role'] === 'admin' ? 'danger' : 
                                ($user['role'] === 'preparer' ? 'warning' : 'info') 
                            ?>">
                                <?= ucfirst($user['role']) ?>
                            </span>
                        </td>
                        <td><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                        <td>
                            <a href="/users/edit/<?= $user['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <?php if ($user['role'] !== 'admin'): ?>
                            <a href="/users/delete/<?= $user['id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this user?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($users['last_page'] > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if ($users['current_page'] > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $users['current_page'] - 1 ?>&role=<?= urlencode($role) ?>">Previous</a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $users['last_page']; $i++): ?>
                    <li class="page-item <?= $i === $users['current_page'] ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&role=<?= urlencode($role) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($users['current_page'] < $users['last_page']): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $users['current_page'] + 1 ?>&role=<?= urlencode($role) ?>">Next</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>
