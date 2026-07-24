<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>MiniShop MVC — Danh muc</title>
  <style>
    body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; color:#222; }
    table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
    th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
    th { background: #f4f4f4; }
    form.inline { display: inline; }
    .msg-error { background:#fdecea; color:#a61b1b; padding:8px 12px; border:1px solid #f5c2c0; border-radius:4px; margin-bottom:12px; }
    .msg-ok { background:#eaf7ea; color:#1a7a1a; padding:8px 12px; border:1px solid #b9e3b9; border-radius:4px; margin-bottom:12px; }
    input[type=text] { padding:6px; width:250px; }
    button, .btn { padding:6px 12px; cursor:pointer; }
    .btn-danger { background:#e53935; color:#fff; border:none; }
    nav a { margin-right: 12px; }
  </style>
</head>
<body>
  <h1>MiniShop — Danh muc (MVC Mini)</h1>
  <nav>
    <a href="index.php?controller=category&action=index">Danh sach</a> |
    <a href="index.php?controller=category&action=create">+ Them danh muc</a>
  </nav>
  <hr>
