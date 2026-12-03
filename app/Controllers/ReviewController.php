<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Author;
use App\Models\Category;
use App\Models\Review;
use Exception;

class ReviewController extends Controller
{
    public function create()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'author/login');
            exit;
        }

        $category = new Category();
        $categories = $category->getAll();

        $reviewModel = new Review();
        $allYourReviews = $reviewModel->getByAuthorId($_SESSION['user_id']) ?? [];
        $yourReviews = array_slice($allYourReviews, 0, 5);

        $this->renderView('review/create', [
            'pageTitle'        => 'Create Review',
            'categories'       => $categories,
            'yourReviews'      => $yourReviews,
            'totalYourReviews' => count($allYourReviews)
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                //=== Step 1: Lấy dữ liệu từ Form ===//
                $title = $_POST['title'] != null ? trim($_POST['title']) : null;
                $summary = $_POST['summary'] != null ? trim($_POST['summary']) : null;
                $content = $_POST['content'] != null ? trim($_POST['content']) : null;
                $category_id = $_POST['category_id'] != null ? $_POST['category_id'] : 0;

                $created_at = date("Y-m-d");
                $author_id = $_SESSION['user_id'];

                $image_name = null;
                $imageFile = $_FILES['image_name'];
                if (isset($imageFile) && $imageFile['error'] == UPLOAD_ERR_OK) {
                    $fileTmpPath = $imageFile['tmp_name'];
                    $fileName = $imageFile['name'];
                    $fileSize = $imageFile['size'];

                    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                    if(in_array($extension, $allowExtensions)){
                        $maxSize = 3 * 1024 * 1024;
                        if($fileSize < $maxSize){
                            $image_name = uniqid() . "." . $extension;
                            $uploadFolder = UPLOAD_PATH;
                            if(!is_dir($uploadFolder)){
                                mkdir($uploadFolder, 0755, true);
                            }
                            $destinationPath = $uploadFolder . $image_name;
                            move_uploaded_file($fileTmpPath, $destinationPath);
                        }
                    }

                }

                //=== Step 2: Kiểm tra dữ liệu đầu vào ===//
                if (empty($title)) {
                    die("Vui lòng nhập tiêu đề!");
                }

                //=== Step 3: Đóng gói dữ liệu ===//
                $data = [
                    'title' => $title,
                    'summary' => $summary,
                    'content' => $content,
                    'image_name' => $image_name,
                    'category_id' => $category_id,
                    'author_id' => $author_id,
                    'created_at' => $created_at
                ];

                //=== Step 4 Gọi Model hoặc Service/Repository để lưu ===//
                $review = new Review();
                $result = $review->create($data);

                if ($result) {
                    // Nếu lưu thành công, CHUYỂN HƯỚNG (Redirect) người dùng về trang danh sách (hiện chưa khai báo)
                    // Tránh tình trạng người dùng F5 bị lặp lại hành động gửi form
                    header('Location: ' . ROOT_URL . 'review/create');
                    exit();
                } else {
                    echo "Đã xảy ra lỗi trong quá trình lưu dữ liệu.";
                }
            } catch (Exception $ex) {
                var_dump($ex);
            }
        }
    }

    public function getYourReviews()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'author/login');
            exit;
        }

        try {
            $reviewModel = new Review();
            $reviews = $reviewModel->getByAuthorId($_SESSION['user_id']);

            $this->renderView('review/author-reviews', [
                'pageTitle' => 'Your Reviews',
                'reviews' => $reviews ?? []
            ]);
        } catch (Exception $ex) {
            $this->renderView('review/author-reviews', [
                'pageTitle' => 'Your Reviews',
                'reviews' => [],
                'message' => $ex->getMessage()
            ]);
        }
    }

    public function getReviews()
    {
    try {
        $review = new Review();
        $reviews = $review->getAll();

        $author = new Author();
        $authors = $author->getAll();

        $this->renderView('review/review', [
            'pageTitle' => 'Reviews',
            'reviews' => $reviews ?? [],
            'author_name' => $authors['author_name'] ?? []
        ]);
    } catch (Exception $ex) {
        $this->renderView('review/review', [
            'pageTitle' => 'Reviews',
            'reviews' => [],
            'message' => $ex->getMessage()
        ]);
    }
    }

    public function detail($id)
    {
        try {
            $reviewModel = new Review();
            $review = $reviewModel->getById($id);
            $recentReviews = $reviewModel->getRecent(5);

            if (!$review) {
                throw new Exception("Review not found.");
            }

            $this->renderView('review/review-details', [
                'pageTitle' => 'Review Detail',
                'review' => $review,
                'recentReviews' => $recentReviews ?? []
            ]);
        } catch (Exception $ex) {
            $this->renderView('review/review-details', [
                'pageTitle' => 'Review Detail',
                'review' => null,
                'message' => $ex->getMessage()
            ]);
        }
    }

    public function edit($id)
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'author/login');
            exit;
        }

        if (empty($id) || !is_numeric($id)) {
            header('Location: ' . ROOT_URL . 'review/getReviews');
            exit;
        }

        $reviewModel = new Review();
        $review = $reviewModel->getById($id);

        if (!$review) {
            die("Không tìm thấy bài đánh giá này.");
        }

        if ($review['author_id'] != $_SESSION['user_id']) {
            die("Bạn không có quyền chỉnh sửa bài đánh giá này.");
        }

        $category = new Category();
        $categories = $category->getAll();
        $recentReviews = $reviewModel->getRecent(5);

        $this->renderView('review/edit', [
            'pageTitle' => 'Chỉnh sửa bài đánh giá',
            'review' => $review,
            'categories' => $categories ?? [],
            'recentReviews' => $recentReviews ?? []
        ]);
    }

    public function update($id = null)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_SESSION['user_id'])) {
                header('Location: ' . ROOT_URL . 'author/login');
                exit;
            }

            try {
                $reviewModel = new Review();
                $existingReview = $reviewModel->getById($id);

                if (!$existingReview || $existingReview['author_id'] != $_SESSION['user_id']) {
                    die("Bạn không có quyền cập nhật bài đánh giá này.");
                }

                //=== Step 1: Lấy dữ liệu từ Form ===//
                $title = isset($_POST['title']) ? trim($_POST['title']) : null;
                $summary = isset($_POST['summary']) ? trim($_POST['summary']) : null;
                $content = isset($_POST['content']) ? trim($_POST['content']) : null;
                $category_id = $_POST['category_id'] ?? $existingReview['category_id'];

                // Giữ ảnh cũ nếu người dùng không tải ảnh mới lên
                $image_name = $existingReview['image_name'];
                $imageFile = $_FILES['image_name'] ?? null;
                if (isset($imageFile) && $imageFile['error'] == UPLOAD_ERR_OK) {
                    $fileTmpPath = $imageFile['tmp_name'];
                    $fileName = $imageFile['name'];
                    $fileSize = $imageFile['size'];

                    $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                    $allowExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                    if (in_array($extension, $allowExtensions)) {
                        $maxSize = 3 * 1024 * 1024;
                        if ($fileSize < $maxSize) {
                            $newImageName = uniqid() . "." . $extension;
                            $uploadFolder = UPLOAD_PATH;
                            if (!is_dir($uploadFolder)) {
                                mkdir($uploadFolder, 0755, true);
                            }
                            if (move_uploaded_file($fileTmpPath, $uploadFolder . $newImageName)) {
                                if (!empty($image_name) && file_exists($uploadFolder . $image_name)) {
                                    unlink($uploadFolder . $image_name);
                                }
                                $image_name = $newImageName;
                            }
                        }
                    }
                }

                //=== Step 2: Kiểm tra dữ liệu đầu vào ===//
                if (empty($title)) {
                    die("Vui lòng nhập tiêu đề!");
                }

                //=== Step 3: Đóng gói dữ liệu ===//
                $data = [
                    'id' => $id,
                    'title' => $title,
                    'summary' => $summary,
                    'content' => $content,
                    'image_name' => $image_name,
                    'category_id' => $category_id
                ];

                //=== Step 4: Gọi Model để cập nhật ===//
                $result = $reviewModel->update($data);

                if ($result) {
                    header('Location: ' . ROOT_URL . 'review/detail/' . $id);
                    exit();
                } else {
                    echo "Đã xảy ra lỗi trong quá trình cập nhật dữ liệu.";
                }
            } catch (Exception $ex) {
                var_dump($ex);
            }
        }
    }

    public function delete($id)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (empty($_SESSION['user_id'])) {
                header('Location: ' . ROOT_URL . 'author/login');
                exit;
            }

            try {
                $reviewModel = new Review();
                $review = $reviewModel->getById($id);

                if (!$review || $review['author_id'] != $_SESSION['user_id']) {
                    die("Bạn không có quyền xóa bài đánh giá này.");
                }

                if ($reviewModel->delete($id)) {
                    if (!empty($review['image_name']) && file_exists(UPLOAD_PATH . $review['image_name'])) {
                        unlink(UPLOAD_PATH . $review['image_name']);
                    }
                    header('Location: ' . ROOT_URL . 'review/getReviews');
                    exit();
                } else {
                    echo "Đã xảy ra lỗi trong quá trình xóa dữ liệu.";
                }
            } catch (Exception $ex) {
                var_dump($ex);
            }
        }
    }
}