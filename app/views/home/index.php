<!-- Header -->
<header class="bg-dark py-5">
    <div class="container px-4 px-lg-5 my-5">
        <div class="text-center text-white">
            <h1 class="display-4 fw-bolder">Welcome to Our Artisanal Pastry Shop</h1>
            <p class="lead fw-normal text-white-50 mb-0">Discover the finest handcrafted pastries, cakes, and viennoiseries made with love and tradition</p>
        </div>
    </div>
</header>

<!-- Section-->
<section class="py-5">
    <div class="container px-4 px-lg-5 mt-5">
        <!-- Featured Products Heading -->
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <div class="col mb-5">
                <div class="card h-100">
                    <!-- Product image-->
                    <img class="card-img-top" src="https://dummyimage.com/450x300/dee2e6/6c757d.jpg" alt="..." />
                    <!-- Product details-->
                    <div class="card-body p-4">
                        <div class="text-center">
                            <!-- Product name-->
                            <h5 class="fw-bolder">Featured Pastries</h5>
                            <!-- Product price-->
                            <p class="text-muted">Discover our selection</p>
                        </div>
                    </div>
                    <!-- Product actions-->
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <a class="btn btn-outline-dark mt-auto" href="/catalog">View Catalog</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Products -->
        <?php if (!empty($featuredProducts)): ?>
        <h2 class="text-center mb-4">Featured Products</h2>
        <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
            <?php foreach ($featuredProducts as $product): ?>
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
                        </div>
                    </div>
                    <!-- Product actions-->
                    <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                        <div class="text-center">
                            <a class="btn btn-outline-dark mt-auto" href="/products/<?= $product['id'] ?>">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Categories Section -->
        <div class="row mt-5">
            <div class="col-12">
                <h2 class="text-center mb-4">Product Categories</h2>
            </div>
        </div>
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-birthday-cake fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Cakes</h5>
                        <p class="card-text">Delicious cakes for every occasion</p>
                        <a href="/catalog?category=cake" class="btn btn-primary">Browse Cakes</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-cookie-bite fa-3x text-success mb-3"></i>
                        <h5 class="card-title">Pastries</h5>
                        <p class="card-text">Traditional French pastries</p>
                        <a href="/catalog?category=pastry" class="btn btn-success">Browse Pastries</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-bread-slice fa-3x text-warning mb-3"></i>
                        <h5 class="card-title">Viennoiseries</h5>
                        <p class="card-text">Buttery croissants and more</p>
                        <a href="/catalog?category=viennoiserie" class="btn btn-warning">Browse Viennoiseries</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-cookie fa-3x text-info mb-3"></i>
                        <h5 class="card-title">Cookies</h5>
                        <p class="card-text">Homemade cookies and biscuits</p>
                        <a href="/catalog?category=cookie" class="btn btn-info">Browse Cookies</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-12 text-center">
                <div class="bg-light p-5 rounded">
                    <h3>Ready to Order?</h3>
                    <p class="lead">Browse our complete catalog and place your order today!</p>
                    <a href="/catalog" class="btn btn-primary btn-lg">View Full Catalog</a>
                </div>
            </div>
        </div>
    </div>
</section>