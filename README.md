# cse485-ms-05 — MVC Mini cho `categories`

CRUD danh mục theo mô hình MVC mini (tự viết, không framework), tách rõ
Model / Controller / View + Front Controller có whitelist.

## Cấu trúc thư mục

```
minishop-05/
├── schema.sql
├── README.md
├── ARCHITECTURE.md
├── .gitignore
├── config/
│   └── database.php        # chỉ tạo kết nối PDO
├── models/
│   └── CategoryModel.php    # CRUD thuần, trả mảng — KHÔNG echo HTML
├── controllers/
│   └── CategoryController.php  # đọc input, gọi Model, chọn View, redirect + flash
├── views/
│   ├── partials/
│   │   ├── _header.php
│   │   └── _footer.php
│   └── category/
│       ├── index.php
│       ├── create.php
│       └── edit.php
└── public/
    └── index.php            # Front Controller — 1 cửa duy nhất + whitelist
```

## Cài đặt & chạy

1. **Database:** dùng chung DB `minishop_cse485` đã tạo ở Phiếu 04.
   Nếu máy bạn chưa có, import `schema.sql` (phpMyAdmin -> Import, hoặc
   `mysql -u root -p < schema.sql`).

2. **Copy thư mục `minishop-05/` vào** `C:\xampp\htdocs\minishop-05\`
   (giữ nguyên cấu trúc bên trong, kể cả `config/`, `models/`, `controllers/`, `views/`).

3. **Sửa `config/database.php`** nếu MySQL của bạn có mật khẩu khác XAMPP mặc định.

4. **Bật Apache + MySQL** trong XAMPP, truy cập:

   ```
   http://localhost/minishop-05/public/index.php?controller=category&action=index
   ```

## URL các action

| Chức năng | URL |
|---|---|
| Danh sách | `public/index.php?controller=category&action=index` |
| Thêm mới (form + submit) | `public/index.php?controller=category&action=create` |
| Sửa | `public/index.php?controller=category&action=edit&id=1` |
| Xóa (chỉ nhận POST, có form ẩn trong trang list) | `public/index.php?controller=category&action=delete` |

## Nguyên tắc kiến trúc đã áp dụng

- **Model** (`CategoryModel`): chỉ có `all() / find() / create() / update() / delete()`,
  chỉ trả về mảng/bool/int. Không có 1 dòng HTML nào.
- **Controller** (`CategoryController`): đọc `$_GET`/`$_POST`, validate, gọi Model,
  `require` đúng file View, dùng `header('Location: ...')` để redirect (PRG).
  Không viết SQL, không viết HTML dài (chỉ include view).
- **View** (`views/category/*.php`): chỉ nhận biến do Controller chuẩn bị sẵn
  (`$categories`, `$errors`, `$name`, ...), in HTML + `htmlspecialchars()`.
  Không gọi `db()`, không `new PDO`.
- **Front Controller** (`public/index.php`): điểm vào duy nhất, có
  `session_start()` đầu file, và **whitelist** cứng cho `controller`/`action`
  — không bao giờ `new $_GET['controller']` trực tiếp.
- **Flash message**: lưu `$_SESSION['flash']` sau khi create/update/delete
  thành công, đọc và `unset` ngay trong `index()` — chỉ hiển thị đúng 1 lần,
  tránh lặp lại khi F5 hay bookmark URL.

## Checklist

- [x] Thêm / Sửa / Xóa được qua `?controller=category&action=...`
- [x] View không chứa PDO / Model không `echo` HTML
- [x] Front Controller có whitelist controller + action
- [x] Flash message chỉ hiện 1 lần sau redirect (PRG)
- [x] `ARCHITECTURE.md` mô tả luồng Thêm category + so sánh với Phiếu 04

## Kịch bản test tay / quay video

1. Vào `index` — thấy danh sách từ DB.
2. Bấm "+ Them danh muc" -> điền `Tai nghe` -> Luu -> quay lại `index` thấy
   thông báo "Da them danh muc moi." + dòng mới.
3. F5 lại trang `index` — thông báo **không** hiện lại (đúng PRG + flash 1 lần).
4. Sửa mô tả của `Tai nghe` — lưu, thấy cập nhật + thông báo.
5. Thêm trùng tên `Chuot` — thấy lỗi thân thiện ngay trong form, không trắng trang.
6. Xóa `Tai nghe` — quay về `index`, danh sách sạch lại.
