<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use Exception;

class CategoryController extends Controller
{
    public function create()
    {
        $category = new Category();
        $categories = $category->getAll();
        $this->renderView('category/create', [
            'pageTitle' => 'Tạo danh mục',
            'categories' => $categories
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                //=== Step 1: Lấy dữ liệu từ Form ===//
                $name = $_POST['name'] != null ? trim($_POST['name']) : null;
                $description = $_POST['description'] != null ? trim($_POST['description']) : null;

                //=== Step 2: Kiểm tra dữ liệu đầu vào ===//
                if (empty($name)) {
                    die("Vui lòng nhập tên Danh mục!");
                }

                //=== Step 3: Đóng gói dữ liệu ===//
                $data = [
                    'name' => $name,
                    'description' => $description
                ];

                //=== Step 4 Gọi Model hoặc Service/Repository để lưu ===//
                $category = new Category();
                $result = $category->create($data);

                if ($result) {
                    // Nếu lưu thành công, CHUYỂN HƯỚNG (Redirect) người dùng về trang danh sách (hiện chưa khai báo)
                    // Tránh tình trạng người dùng F5 bị lặp lại hành động gửi form
                    header('Location: ' . ROOT_URL . 'category/create');
                    exit();
                } else {
                    echo "Đã xảy ra lỗi trong quá trình lưu dữ liệu.";
                }
            } catch (Exception $ex) {
                var_dump($ex);
            }
        }
    }

    public function edit($id)
    {
        $category = new Category();
        $categories = $category->getAll();
        $cate = $category->getById($id);
        $this->renderView('category/edit', [
            'pageTitle' => 'Tạo danh mục',
            'categories' => $categories,
            'cate' => $cate
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                //=== Step 1: Lấy dữ liệu từ Form ===//
                $id = $_POST['id'];
                $name = $_POST['name'] != null ? trim($_POST['name']) : null;
                $description = $_POST['description'] != null ? trim($_POST['description']) : null;

                //=== Step 2: Kiểm tra dữ liệu đầu vào ===//
                if (empty($name)) {
                    die("Vui lòng nhập tên Danh mục!");
                }

                //=== Step 3: Đóng gói dữ liệu ===//
                $data = [
                    'id' => $id,
                    'name' => $name,
                    'description' => $description
                ];

                //=== Step 4 Gọi Model hoặc Service/Repository để lưu ===//
                $category = new Category();
                $result = $category->update($data);

                if ($result) {
                    // Nếu lưu thành công, CHUYỂN HƯỚNG (Redirect) người dùng về trang danh sách (hiện chưa khai báo)
                    // Tránh tình trạng người dùng F5 bị lặp lại hành động gửi form
                    header('Location: ' . ROOT_URL . 'category/create');
                    exit();
                } else {
                    echo "Đã xảy ra lỗi trong quá trình lưu dữ liệu.";
                }
            } catch (Exception $ex) {
                var_dump($ex);
            }
        }
    }

    public function delete($id)
    {
        $category = new Category();
        $cate = $category->getById($id);
        if (!$cate) {
            echo json_encode([
                'success' => false,
                'message' => 'Category not found!'
            ]);
            return;
        }

        ob_start();
?>

        <div class="card">
            <div class="card-header">
                <h5>Category Details</h5>
            </div>

            <div class="card-body">
                <p>
                    <strong>ID:</strong>
                    <?= htmlspecialchars($cate['id']) ?>
                </p>

                <p>
                    <strong>Name:</strong>
                    <?= htmlspecialchars($cate['name']) ?>
                </p>

                <p>
                    <strong>Description:</strong>
                    <?= htmlspecialchars($cate['description'] ?? '') ?>
                </p>

                <div class="row">
                    <div class="col-md-12" style="text-align: center;">
                        <button type="button" onclick="deleteCategory(<?= $cate['id'] ?>)" class="btn btn-danger">DELETE</button>
                    </div>
                </div>
            </div>
        </div>

<?php
        $html = ob_get_clean();

        header('Content-Type: application/json; charset=utf-8');
        

        echo json_encode([
            'success' => true,
            'html' => $html
        ]);
    }

    public function deleteById($id)
    {
        try {
            $category = new Category();
            $category->delete($id);
            echo json_encode([
                'success' => true,
                'message' => "Xóa thành công"
            ]);
        } catch (Exception $ex) {
            echo json_encode([
                'success' => false,
                'message' => $ex->getMessage()
            ]);
        }
    }

    public function getCategories()
    {
    try {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'author/login');
            exit;
        }
        
        $category = new Category();
        $categories = $category->getAll();

        $this->renderView('category/category-list', [
            'pageTitle' => 'Categories',
            'categories' => $categories ?? []
        ]);
    } catch (Exception $ex) {
        $this->renderView('category/category-list', [
            'pageTitle' => 'Categories',
            'categories' => [],
            'message' => $ex->getMessage()
        ]);
    }
    }
}
