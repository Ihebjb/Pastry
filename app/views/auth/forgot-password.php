<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <h1 class="h3 mb-3">Forgot Password</h1>
    <p class="text-muted">Enter your email address and we'll send you instructions to reset your password.</p>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" class="form-control <?= !empty($errors['email'])?'is-invalid':'' ?>">
        <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div><?php endif; ?>
      </div>
      <button class="btn btn-primary">Send reset link</button>
    </form>
  </div>
</div>