<?php
// View chỉ nhận biến đã được Controller chuẩn bị sẵn: $categories, $flash
// TUYỆT ĐỐI không gọi db() / new PDO / viết SQL ở đây.

// Sửa lại đường dẫn: dirname(__DIR__) trỏ về thư mục 'views', 
// sau đó nối tiếp với '/partials/_header.php'
require_once dirname(__DIR__) . '/partials/_header.php';
?>

<?php if (!empty($flash)): ?>
  <div class="msg-ok"><?= htmlspecialchars((string)$flash, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Tên</th>
      <th>Mô tả</th>
      <th>Tạo lúc</th>
      <th>Thao tác</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($categories)): ?>
      <tr><td colspan="5">Chưa có danh mục nào.</td></tr>
    <?php else: ?>
      <?php foreach ($categories as $c): ?>
        <tr>
          <td><?= (int) $c['id'] ?></td>
          <td><?= htmlspecialchars((string)$c['name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string)($c['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars((string)$c['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
          <td>
            <a href="index.php?controller=category&action=edit&id=<?= (int) $c['id'] ?>">Sửa</a>
            &nbsp;|&nbsp;
            <!-- Form xóa sử dụng POST để bảo mật -->
            <form class="inline" style="display:inline;" method="post" action="index.php?controller=category&action=delete"
                  onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục \'<?= htmlspecialchars((string)$c['name'], ENT_QUOTES, 'UTF-8') ?>\'?');">
              <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
              <button type="submit" class="btn-danger">Xóa</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

<?php 
// Sửa tương tự cho footer
require_once dirname(__DIR__) . '/partials/_footer.php'; 
?>
