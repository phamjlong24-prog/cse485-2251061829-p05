# ARCHITECTURE — MVC Mini cho `categories`

## Luồng request "Thêm category" (Create)

```
1) User bấm "+ Them danh muc"
   Browser  ──GET──►  public/index.php?controller=category&action=create
                              │
                              ▼
                    Front Controller (public/index.php)
                    - session_start()
                    - kiểm tra whitelist: controller=category, action=create -> hợp lệ
                    - require CategoryController.php
                    - new CategoryController()->create()
                              │
                              ▼
                    CategoryController::create()
                    - REQUEST_METHOD = GET -> chưa có $_POST
                    - require views/category/create.php  (render form rỗng)
                              │
                              ▼
                    View: views/category/create.php
                    - In ra <form method="post" action="...action=create">
   Browser  ◄── HTML form ────┘

2) User điền form, bấm Luu
   Browser  ──POST (name, description)──►  public/index.php?controller=category&action=create
                              │
                              ▼
                    Front Controller -> whitelist OK -> CategoryController::create()
                              │
                              ▼
                    CategoryController::create()
                    - REQUEST_METHOD = POST
                    - trim + validate(name, description)
                    - Neu loi:  require views/category/create.php (in lai form + $errors)
                    - Neu OK:
                        -> $this->model->create($name, $description)
                                 │
                                 ▼
                        CategoryModel::create()
                        - prepare('INSERT INTO categories ...')
                        - execute([$name, $description])
                        - neu trung UNIQUE(name) -> nem PDOException 23000
                                 │
                                 ▼
                              MySQL: bang categories
                    - Controller bat exception (neu co) hoac thanh cong:
                        -> $_SESSION['flash'] = 'Da them danh muc moi.'
                        -> header('Location: index.php?controller=category&action=index')
                        -> exit
   Browser  ──GET (redirect)──►  public/index.php?controller=category&action=index
                              │
                              ▼
                    CategoryController::index()
                    - $categories = $this->model->all()
                    - $flash = lay tu Session roi unset (chi hien 1 lan)
                    - require views/category/index.php
   Browser  ◄── HTML bang danh sach + thong bao "Da them danh muc moi." ────┘
```

**Tóm tắt vai trò 3 lớp trong luồng trên:**

```
Request ──► Front Controller (whitelist, dispatch)
              │
              ▼
          Controller (đọc $_POST, validate, gọi Model, chọn View, redirect + flash)
              │
              ▼
          Model (SQL PDO thuần, trả mảng/bool/int — không biết HTML, không biết Session)
              │
              ▼
          Database (MySQL)

          View (chỉ nhận biến Controller truyền vào, in HTML + escape,
                không gọi db()/new PDO)
```

## So sánh với Phiếu 04 (1 file "ôm hết")

1. **Tách trách nhiệm rõ ràng.** Ở P04, `create.php` vừa chứa SQL, vừa validate,
   vừa in HTML trong cùng 1 file. Ở P05, 3 việc đó nằm ở 3 nơi khác nhau
   (`CategoryModel`, `CategoryController`, `views/category/create.php`) — sửa
   giao diện không đụng SQL, đổi SQL không đụng HTML.

2. **Một cửa vào (Front Controller) + whitelist.** P04 có nhiều file `.php`
   độc lập (`list.php`, `create.php`, `edit.php`, `delete.php`) truy cập trực
   tiếp. P05 chỉ có `public/index.php`, mọi request đi qua whitelist
   `controller`/`action` trước khi được xử lý — không thể gọi bừa 1 class
   không tồn tại qua `$_GET`.

3. **Model tái sử dụng được.** `CategoryModel` không biết gì về HTTP/HTML,
   nên có thể tái dùng cho API, CLI script, hay unit test sau này mà không
   sửa gì cả — điều P04 không làm được vì SQL bị "dính" vào HTML.

4. **Flash message chuẩn PRG.** P04 dùng `?msg=created` trên URL (dễ đoán,
   dễ bị F5 lặp lại thông báo cũ nếu bookmark URL). P05 dùng
   `$_SESSION['flash']` và `unset` ngay sau khi đọc — chỉ hiện đúng 1 lần,
   sạch hơn.

5. **Dễ mở rộng sang framework.** Cấu trúc
   `controller/action` + Model tách biệt là bước đệm trực tiếp để hiểu
   Laravel: `index.php?controller=&action=` ↔ `routes/web.php`,
   `CategoryController` ↔ `app/Http/Controllers`, `CategoryModel` ↔
   Eloquent `Model` (Phiếu 06).
