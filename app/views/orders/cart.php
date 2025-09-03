<h1 class="h3 mb-3">Shopping Cart</h1>
<?php if (empty($products)): ?>
  <div class="alert alert-info">Your cart is empty. <a href="/catalog" class="alert-link">Browse the catalog</a>.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Product</th>
          <th class="text-end">Qty</th>
          <th class="text-end">Price</th>
          <th class="text-end">Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $product): ?>
          <tr>
            <td><?= htmlspecialchars($product['name']) ?></td>
            <td class="text-end"><?= (int)$product['cart_quantity'] ?></td>
            <td class="text-end">$<?= number_format($product['price'], 2) ?></td>
            <td class="text-end">$<?= number_format($product['subtotal'], 2) ?></td>
            <td class="text-end">
              <form method="post" action="/cart/remove" class="d-inline">
                <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Remove</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th class="text-end">$<?= number_format($total, 2) ?></th>
          <th></th>
        </tr>
      </tfoot>
    </table>
  </div>
  <div class="d-flex justify-content-between">
    <a href="/catalog" class="btn btn-outline-secondary">Continue shopping</a>
    <a href="/checkout" class="btn btn-primary">Proceed to checkout</a>
  </div>
<?php endif; ?>