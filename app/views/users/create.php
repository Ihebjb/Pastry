<h1 class="h3">Create User</h1>
<form method="post" class="row g-3 mt-2">
  <div class="col-md-6">
    <label class="form-label">Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($data['name'] ?? '') ?>" class="form-control <?= !empty($errors['name'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['name'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['name']) ?></div><?php endif; ?>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($data['email'] ?? '') ?>" class="form-control <?= !empty($errors['email'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['email'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['email']) ?></div><?php endif; ?>
  </div>
  <div class="col-md-6">
    <label class="form-label">Password</label>
    <input type="password" name="password" class="form-control <?= !empty($errors['password'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['password'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div><?php endif; ?>
  </div>
  <div class="col-md-6">
    <label class="form-label">Confirm Password</label>
    <input type="password" name="password_confirm" class="form-control <?= !empty($errors['password_confirm'])?'is-invalid':'' ?>">
    <?php if (!empty($errors['password_confirm'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['password_confirm']) ?></div><?php endif; ?>
  </div>
  <div class="col-md-4">
    <label class="form-label">Role</label>
    <select name="role" class="form-select <?= !empty($errors['role'])?'is-invalid':'' ?>">
      <?php foreach (["admin","preparer","client"] as $r): ?>
        <option value="<?= $r ?>" <?= ($data['role'] ?? 'client')===$r?'selected':'' ?>><?= ucfirst($r) ?></option>
      <?php endforeach; ?>
    </select>
    <?php if (!empty($errors['role'])): ?><div class="invalid-feedback"><?= htmlspecialchars($errors['role']) ?></div><?php endif; ?>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Create</button>
    <a href="/users" class="btn btn-outline-secondary">Cancel</a>
  </div>
</form>