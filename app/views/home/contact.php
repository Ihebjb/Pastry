<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <h1 class="h3 mb-3">Contact Us</h1>
    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($data['name'] ?? '') ?>" class="form-control <?= !empty($errors['name'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>" class="form-control <?= !empty($errors['email'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="message" rows="5" class="form-control <?= !empty($errors['message'])?'is-invalid':'' ?>"><?= htmlspecialchars($data['message'] ?? '') ?></textarea>
        <?php if (!empty($errors['message'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['message']) ?></div><?php endif; ?>
      </div>
      <button class="btn btn-primary">Send</button>
    </form>
  </div>
</div>

