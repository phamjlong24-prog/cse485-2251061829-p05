<?php
// Nhận sẵn từ Controller: $errors (array), $name, $description
require __DIR__ . '/../partials/_header.php';
?>

<h2>Them danh muc</h2>

<?php foreach ($errors as $err): ?>
  <div class="msg-error"><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></div>
<?php endforeach; ?>

<form method="post" action="index.php?controller=category&action=create">
  <p>
    <label>Ten danh muc:<br>
      <input type="text" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required>
    </label>
  </p>
  <p>
    <label>Mo ta:<br>
      <input type="text" name="description" value="<?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?>">
    </label>
  </p>
  <button type="submit" class="btn">Luu</button>
</form>

<?php require __DIR__ . '/../partials/_footer.php'; ?>
