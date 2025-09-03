<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <h1 class="h3 mb-3">Reset Password</h1>
    <form method="post">
      <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">
      <div class="mb-3">
        <label class="form-label">New Password</label>
        <input type="password" name="password" class="form-control <?= !empty($errors['password'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div><?php endif; ?>
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirm" class="form-control <?= !empty($errors['password_confirm'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['password_confirm'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password_confirm']) ?></div><?php endif; ?>
      </div>
      <?php if (!empty($errors['general'])): ?><div class="alert alert-danger"><?= htmlspecialchars($errors['general']) ?></div><?php endif; ?>
      <button class="btn btn-primary">Reset Password</button>
    </form>
  </div>
</div>