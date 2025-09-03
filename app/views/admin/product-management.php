<?php
$pageTitle = 'Product Management';
?>

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Product Management</h1>
    <div>
        <a href="/products/create" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Add Product
        </a>
    </div>
</div>

<!-- Filter Options -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Products</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row">
            <div class="col-md-4">
                <label for="category">Category:</label>
                <select name="category" id="category" class="form-control">
                    <option value="">All Categories</option>
                    <!-- You would populate this with actual categories -->
                </select>
            </div>
            <div class="col-md-4">
                <label>&nbsp;</label>
                <button type="submit" class="btn btn-primary form-control">Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Products</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products['items'] as $product): ?>
                    <tr>
                        <td><?= $product['id'] ?></td>
                        <td>
                            <?php if (!empty($product['image_url'])): ?>
                                <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 30px; height: 30px; object-fit: cover; margin-right: 10px;">
                            <?php endif; ?>
                            <?= htmlspecialchars($product['name']) ?>
                        </td>
                        <td><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></td>
                        <td>$<?= number_format($product['price'], 2) ?></td>
                        <td>
                            <span class="badge badge-<?= $product['stock_quantity'] <= 10 ? 'danger' : 'success' ?>">
                                <?= $product['stock_quantity'] ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?= $product['is_active'] ? 'success' : 'secondary' ?>">
                                <?= $product['is_active'] ? 'Active' : 'Inactive' ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge badge-<?= $product['is_featured'] ? 'primary' : 'light' ?>">
                                <?= $product['is_featured'] ? 'Featured' : 'Regular' ?>
                            </span>
                        </td>
                        <td>
                            <a href="/products/edit/<?= $product['id'] ?>" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/products/toggle-featured/<?= $product['id'] ?>" class="btn btn-sm btn-<?= $product['is_featured'] ? 'warning' : 'info' ?>">
                                <i class="fas fa-star"></i>
                            </a>
                            <a href="/products/toggle-active/<?= $product['id'] ?>" class="btn btn-sm btn-<?= $product['is_active'] ? 'warning' : 'success' ?>">
                                <i class="fas fa-toggle-<?= $product['is_active'] ? 'off' : 'on' ?>"></i>
                            </a>
                            <a href="/products/delete/<?= $product['id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure you want to delete this product?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($products['last_page'] > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination">
                <?php if ($products['current_page'] > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $products['current_page'] - 1 ?>&category=<?= urlencode($category) ?>">Previous</a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $products['last_page']; $i++): ?>
                    <li class="page-item <?= $i === $products['current_page'] ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&category=<?= urlencode($category) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($products['current_page'] < $products['last_page']): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $products['current_page'] + 1 ?>&category=<?= urlencode($category) ?>">Next</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>
