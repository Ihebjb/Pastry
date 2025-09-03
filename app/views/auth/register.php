<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <h1 class="h3 mb-3">Register</h1>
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
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control <?= !empty($errors['password'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirm" class="form-control <?= !empty($errors['password_confirm'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['password_confirm'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password_confirm']) ?></div><?php endif; ?>
      </div>
      <div class="d-flex justify-content-between">
        <button class="btn btn-primary">Create account</button>
        <a href="/auth/login" class="small">Already have an account?</a>
      </div>
    </form>
  </div>
</div>