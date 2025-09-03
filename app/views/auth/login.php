<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <h1 class="h3 mb-3">Login</h1>
    <form method="post" novalidate>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" class="form-control <?= !empty($errors['email'])||!empty($errors['auth'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control <?= !empty($errors['password'])||!empty($errors['auth'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div><?php endif; ?>
        <?php if (!empty($errors['auth'])): ?><div class="invalid-feedback d-block"><?= htmlspecialchars($errors['auth']) ?></div><?php endif; ?>
      </div>
      <div class="d-flex justify-content-between align-items-center">
        <button class="btn btn-primary">Login</button>
        <a href="/auth/forgot" class="small">Forgot password?</a>
      </div>
    </form>
  </div>
</div>