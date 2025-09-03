<div class="row g-4">
  <div class="col-md-6">
    <?php if (!empty($product['image_url'])): ?>
      <img src="<?= htmlspecialchars($product['image_url']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['name']) ?>">
    <?php else: ?>
      <div class="bg-light rounded" style="width:100%;height:300px;"></div>
    <?php endif; ?>
  </div>
  <div class="col-md-6">
    <h1 class="h3 mb-3"><?= htmlspecialchars($product['name']) ?></h1>
    <p class="text-muted fs-5">$<?= number_format($product['price'], 2) ?></p>
    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>

    <form action="/cart/add" method="post" class="d-flex gap-2 align-items-center mt-3">
      <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
      <label class="me-2">Qty</label>
      <input type="number" name="quantity" value="1" min="1" max="<?= (int)$product['stock_quantity'] ?>" class="form-control" style="width:120px">
      <button class="btn btn-primary" type="submit">Add to cart</button>
    </form>
  </div>
</div>