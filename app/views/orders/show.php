<h1 class="h4 mb-3">Order #<?= (int)$order['id'] ?></h1>
<p class="text-muted">Status: <span class="badge bg-secondary"><?= ucwords(str_replace('_',' ', $order['status'])) ?></span></p>

<div class="table-responsive">
  <table class="table table-striped align-middle">
    <thead>
      <tr>
        <th>Product</th>
        <th class="text-end">Qty</th>
        <th class="text-end">Price</th>
        <th class="text-end">Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php $total = 0; foreach ($order['items'] as $item): $subtotal = $item['quantity'] * $item['price']; $total += $subtotal; ?>
      <tr>
        <td><?= htmlspecialchars($item['product_name'] ?? ('#'.$item['product_id'])) ?></td>
        <td class="text-end"><?= (int)$item['quantity'] ?></td>
        <td class="text-end">$<?= number_format($item['price'], 2) ?></td>
        <td class="text-end">$<?= number_format($subtotal, 2) ?></td>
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

<a class="btn btn-outline-secondary" href="/orders">Back to orders</a>