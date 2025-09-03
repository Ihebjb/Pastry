<h1 class="h3 mb-3">My Profile</h1>
<div class="row g-4">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Update Profile</div>
      <div class="card-body">
        <form method="post">
          <input type="hidden" name="action" value="update_profile">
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
          <button class="btn btn-primary">Save</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">Change Password</div>
      <div class="card-body">
        <form method="post">
          <input type="hidden" name="action" value="change_password">
          <div class="mb-3">
            <label class="form-label">Current Password</label>
            <input type="password" name="current_password" class="form-control <?= !empty($errors['current_password'])?'is-invalid':'' ?>">
            <?php if (!empty($errors['current_password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['current_password']) ?></div><?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">New Password</label>
            <input type="password" name="new_password" class="form-control <?= !empty($errors['new_password'])?'is-invalid':'' ?>">
            <?php if (!empty($errors['new_password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['new_password']) ?></div><?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control <?= !empty($errors['confirm_password'])?'is-invalid':'' ?>">
            <?php if (!empty($errors['confirm_password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['confirm_password']) ?></div><?php endif; ?>
          </div>
          <button class="btn btn-primary">Update Password</button>
        </form>
      </div>
    </div>
  </div>
</div>