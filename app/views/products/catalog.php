<!-- Header -->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Product Catalog</h1>
            <p class="lead fw-normal text-white-50 mb-0">Browse our selection of artisanal pastries and desserts</p>
        </div>
    </div>
</header>

<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        
        <!-- Search and Filter Section -->
        <div class="row mb-4">
            <div class="col-md-8">
                <form method="GET" action="/catalog" class="d-flex">
                    <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" 
                           class="form-control me-2" placeholder="Search products...">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select" onchange="this.form.submit()">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat['slug']) ?>" <?= ($category ?? '') === $cat['slug'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Results Info -->
        <?php if (!empty($search) || !empty($category)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-info">
                    <?php if (!empty($search) && !empty($category)): ?>
                        Showing results for "<?= htmlspecialchars($search) ?>" in <?= htmlspecialchars(ucfirst($category)) ?> category
                    <?php elseif (!empty($search)): ?>
                        Showing results for "<?= htmlspecialchars($search) ?>"
                    <?php elseif (!empty($category)): ?>
                        Showing products in <?= htmlspecialchars(ucfirst($category)) ?> category
                    <?php endif; ?>
                    <a href="/catalog" class="btn btn-sm btn-outline-info ms-2">Clear Filters</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Products Grid -->
        <?php if (!empty($products['items'])): ?>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php foreach ($products['items'] as $product): ?>
            <div class="col mb-5">
                <div class="card h-100">
                    <!-- Product image-->
                    <?php 
                    $imageUrl = 'https://dummyimage.com/450x300/dee2e6/6c757d.jpg'; // Default placeholder
                    
                    if (!empty($product['image_url'])) {
                        // Handle both old format (with leading slash) and new format
                        $cleanUrl = ltrim($product['image_url'], '/'); // Remove leading slash if present
                        $filePath = 'public/' . $cleanUrl;
                        
                        if (file_exists($filePath)) {
                            $imageUrl = $cleanUrl; // Use the clean URL without leading slash
                        }
                        // If file doesn't exist, keep the placeholder
                    }
                    ?>
                    <img class="card-img-top" src="<?= htmlspecialchars($imageUrl) ?>" alt="<?= htmlspecialchars($product['name']) ?>" />
                    <!-- Product details-->
                    <div class="card-body p-4">
                        <div class="text-center">
                            <!-- Product name-->
                            <h5 class="fw-bolder"><?= htmlspecialchars($product['name']) ?></h5>
                            <!-- Product price-->
                            <span class="text-decoration-line-through">$<?= number_format($product['price'], 2) ?></span>
                            <span class="text-danger fw-bold">$<?= number_format($product['price'], 2) ?></span>
                            <!-- Product description -->
                            <p class="text-muted small"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                            <!-- Stock status -->
                            <?php if ($product['stock_quantity'] > 0): ?>
                                <span class="badge bg-success">In Stock (<?= $product['stock_quantity'] ?>)</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Out of Stock</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <!-- Product actions-->
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <a class="btn btn-outline-dark mt-auto" href="/products/<?= $product['id'] ?>">View Details</a>
                            <?php if ($product['stock_quantity'] > 0): ?>
                            <form action="/cart/add" method="post" class="mt-2">
                                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm">Add to Cart</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($products['last_page'] > 1): ?>
        <div class="row">
            <div class="col-12">
                <nav aria-label="Product pagination">
                    <ul class="pagination justify-content-center">
                        <?php if ($products['current_page'] > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $products['current_page'] - 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($category) ? '&category=' . urlencode($category) : '' ?>">Previous</a>
                        </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $products['current_page'] - 2); $i <= min($products['last_page'], $products['current_page'] + 2); $i++): ?>
                        <li class="page-item <?= $i === $products['current_page'] ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($category) ? '&category=' . urlencode($category) : '' ?>"><?= $i ?></a>
                        </li>
                        <?php endfor; ?>
                        
                        <?php if ($products['current_page'] < $products['last_page']): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $products['current_page'] + 1 ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?><?= !empty($category) ? '&category=' . urlencode($category) : '' ?>">Next</a>
                        </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- No Products Found -->
        <div class="row">
            <div class="col-12 text-center">
                <div class="py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h3>No Products Found</h3>
                    <p class="text-muted">Try adjusting your search criteria or browse all products.</p>
                    <a href="/catalog" class="btn btn-primary">View All Products</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Categories Quick Links -->
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="text-center mb-4">Browse by Category</h3>
            </div>
        </div>
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <?php 
            $buttonColors = ['primary', 'success', 'warning', 'info', 'secondary', 'danger'];
            foreach ($categories as $index => $cat): 
                $colorClass = $buttonColors[$index % count($buttonColors)];
            ?>
            <div class="col-lg-2 col-md-4 col-6 mb-3">
                <a href="/catalog?category=<?= urlencode($cat['slug']) ?>" class="btn btn-outline-<?= $colorClass ?> w-100">
                    <?= htmlspecialchars($cat['name']) ?>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
// Auto-submit form when category changes
document.querySelector('select[name="category"]').addEventListener('change', function() {
    this.form.submit();
});
</script>