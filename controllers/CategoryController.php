<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/CategoryModel.php';

/**
 * CategoryController
 * — Đọc input ($_GET/$_POST), gọi Model để lấy/lưu dữ liệu, chọn View để render.
 * — KHÔNG viết SQL dài, KHÔNG viết HTML dài (chỉ include file view).
 */
class CategoryController 
{
    private CategoryModel $model;

    public function __construct()
    {
        $this->model = new CategoryModel();
    }

    /** GET ?controller=category&action=index */
    public function index(): void
    {
        $categories = $this->model->all();
        $flash = $this->getFlash();

        // Sử dụng đường dẫn tuyệt đối để tránh lỗi
require_once dirname(__DIR__) . '/views/category/index.php';

    }

    /** GET (hiện form) + POST (xử lý thêm) ?controller=category&action=create */
    public function create(): void
    {
        $errors = [];
        $name = '';
        $description = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $errors = $this->validate($name, $description);

            if (empty($errors)) {
                try {
                    $this->model->create($name, $description !== '' ? $description : null);
                    $this->setFlash('Da them danh muc moi.');
                    $this->redirect('index.php?controller=category&action=index');
                } catch (PDOException $e) {
                    $errors[] = $e->getCode() === '23000'
                        ? "Ten danh muc \"{$name}\" da ton tai. Vui long chon ten khac."
                        : 'Co loi khi luu du lieu. Vui long thu lai.';
                }
            }
        }

        require __DIR__ . '/../views/category/create.php';
    }

    /** GET (hiện form) + POST (xử lý sửa) ?controller=category&action=edit&id= */
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(404);
            die('Thieu id danh muc.');
        }

        $category = $this->model->find($id);
        if (!$category) {
            http_response_code(404);
            die('Khong tim thay danh muc voi id = ' . $id);
        }

        $errors = [];
        $name = $category['name'];
        $description = $category['description'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $errors = $this->validate($name, $description);

            if (empty($errors)) {
                try {
                    $this->model->update($id, $name, $description !== '' ? $description : null);
                    $this->setFlash('Da cap nhat danh muc.');
                    $this->redirect('index.php?controller=category&action=index');
                } catch (PDOException $e) {
                    $errors[] = $e->getCode() === '23000'
                        ? "Ten danh muc \"{$name}\" da ton tai. Vui long chon ten khac."
                        : 'Co loi khi cap nhat. Vui long thu lai.';
                }
            }
        }

        require __DIR__ . '/../views/category/edit.php';
    }

    /** POST bat buoc ?controller=category&action=delete */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            die('Method not allowed. Dung form POST de xoa.');
        }

        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0) {
            $this->model->delete($id);
            $this->setFlash('Da xoa danh muc.');
        }

        $this->redirect('index.php?controller=category&action=index');
    }

    // ---------- Helper noi bo (khong phai action) ----------

    private function validate(string $name, string $description): array
    {
        $errors = [];

        if ($name === '') {
            $errors[] = 'Ten danh muc khong duoc de trong.';
        } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
            $errors[] = 'Ten danh muc phai tu 2 den 100 ky tu.';
        }

        if (mb_strlen($description) > 255) {
            $errors[] = 'Mo ta toi da 255 ky tu.';
        }

        return $errors;
    }

    private function setFlash(string $message): void
    {
        $_SESSION['flash'] = $message;
    }

    private function getFlash(): ?string
    {
        if (!empty($_SESSION['flash'])) {
            $msg = $_SESSION['flash'];
            unset($_SESSION['flash']); // chỉ hiện 1 lần
            return $msg;
        }
        return null;
    }

    private function redirect(string $to): void
    {
        header('Location: ' . $to);
        exit;
    }
}
