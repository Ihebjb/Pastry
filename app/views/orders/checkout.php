<h1 class="h3 mb-3">Checkout</h1>
<div class="table-responsive mb-3">
  <table class="table align-middle">
    <thead>
      <tr>
        <th>Product</th>
        <th class="text-end">Qty</th>
        <th class="text-end">Price</th>
        <th class="text-end">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($products as $product): ?>
        <tr>
          <td><?= htmlspecialchars($product['name']) ?></td>
          <td class="text-end"><?= (int)$product['cart_quantity'] ?></td>
          <td class="text-end">$<?= number_format($product['price'], 2) ?></td>
          <td class="text-end">$<?= number_format($product['subtotal'], 2) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="3" class="text-end">Total</th>
        <th class="text-end">$<?= number_format($total, 2) ?></th>
      </tr>
    </tfoot>
  </table>
</div>
<form method="post">
  <button class="btn btn-success">Place order</button>
  <a href="/cart" class="btn btn-outline-secondary">Back to cart</a>
</form>