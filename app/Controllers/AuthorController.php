<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Author;
use App\Services\MailService;
use Exception;

class AuthorController extends Controller
{
    // SIGN UP FUNCTIONS
    public function create()
    {
        $this->renderView('author/create', [
            'pageTitle' => 'Tạo tác giả mới'
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $fullName = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $userName = trim($_POST['user_name'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (empty($fullName)) {
                die("Please Enter Full Name!");
            }
            if (empty($email) || empty($userName)) {
                die("Please fill in all required fields!");
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                die("Please Input A Valid Email!");
            }
            if (empty($userName)) {
                die("Please Enter A Username!");
            }
            if (empty($password)) {
                die("Please Enter a Password!");
            }
            if ($password !== $confirmPassword) {
                die("Unmatched passwords!");
            }

            $data = [
                'full_name' => htmlspecialchars($fullName),
                'email'     => htmlspecialchars($email),
                'user_name' => htmlspecialchars($userName),
                'password'  => password_hash($password, PASSWORD_DEFAULT)
            ];

            try {
                
                $author = new Author();
                    // Check if email already exists in the database
                if ($author->getByEmail($email)) {
                    die("This email is already registered!");
                }

                $result = $author->create($data);

                if ($result) {
                    // Start session immediately using the newly created account
                    $newUser = $author->getByEmail($data['email']);
                    if ($newUser) {
                        session_regenerate_id(true);
                        $_SESSION['user_id']  = $newUser['id'];
                        $_SESSION['username'] = $newUser['user_name'];
                        $_SESSION['email']    = $newUser['email'];
                    }

                    // Tạo nội dung Email dạng HTML
                    $subject = "Xác nhận đăng ký tài khoản thành công";
                    $body = "
                        <h2>Xin chào {$data['user_name']},</h2>
                        <p>Cảm ơn bạn đã đăng ký tài khoản tại website của chúng tôi.</p>
                        <p>Thông tin tài khoản của bạn:</p>
                        <ul>
                            <li><strong>Full Name:</strong> {$data['full_name']}</li>
                            <li><strong>Email:</strong> {$data['email']}</li>
                            <li><strong>Username:</strong> {$data['user_name']}</li>
                        </ul>
                        <p>Nếu bạn không đăng ký tài khoản này, vui lòng bỏ qua email này.</p>";

                    MailService::send($email, $userName, $subject, $body);

                    header('Location: ' . ROOT_URL . 'home/index');
                    exit();
                } else {
                    echo "Đã xảy ra lỗi trong quá trình lưu dữ liệu.";
                }
            } catch (Exception $ex) {
                var_dump($ex);
            }
        } else {
            die("Phương thức truy cập không được hỗ trợ.");
        }
    }

    // LOGIN FUNCTIONS
    public function login()
    {
        $this->renderView('author/login');
    }

    public function handleLogin()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!empty($email) && !empty($password)) {
                $author = new Author();
                $user = $author->getByEmail($email);

                if (!$user) {
                    die("Invalid email or password.");
                }

                $isOK = password_verify($password, $user['password']);
                if ($isOK) {
                    // Tái tạo Session ID để chống tấn công Session Fixation
                    session_regenerate_id(true);

                    // Lưu thông tin định danh vào Session
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['user_name'];
                    $_SESSION['email'] = $user['email'];

                    header("Location: " . ROOT_URL . "home/index");
                    exit();
                } else {
                    die("Tên đăng nhập hoặc mật khẩu không đúng.");
                }
            } else {
                die("Vui lòng nhập đầy đủ thông tin.");
            }
        }
    }
    // SIGNING OUT FUNCTION
    public function logout()
    {
        $_SESSION = [];
        session_unset();
        session_destroy();

        header('Location: ' . ROOT_URL . 'author/login');
        exit();
    }


    public function getAll()
    {
        if (empty($_SESSION['user_id'])) {
            header('Location: ' . ROOT_URL . 'author/login');
            exit;
        }
        
        $author = new Author();
        $authorList = $author->getAll();
        $this->renderView('author/author-list', [
            'pageTitle' => 'Danh sách tác giả',
            'authorList' => $authorList
        ]);
    }

    public function support()
    {
        $success = $_SESSION['support_success'] ?? null;
        $error = $_SESSION['support_error'] ?? null;
        unset($_SESSION['support_success'], $_SESSION['support_error']);

        $this->renderView('author/support', [
            'pageTitle' => 'Student Support',
            'success' => $success,
            'error' => $error
        ]);
    }

    public function sendSupport()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . ROOT_URL . 'author/support');
            exit();
        }

        $studentName = trim($_POST['student_name'] ?? '');
        $studentEmail = trim($_POST['student_email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (empty($studentName) || empty($studentEmail) || empty($subject) || empty($message)) {
            $_SESSION['support_error'] = 'Please fill in all required fields.';
            header('Location: ' . ROOT_URL . 'author/support');
            exit();
        }

        if (!filter_var($studentEmail, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['support_error'] = 'Please enter a valid email address.';
            header('Location: ' . ROOT_URL . 'author/support');
            exit();
        }

        $adminEmail = MAIL_USERNAME;
        $adminName = defined('MAIL_FROM_NAME') ? MAIL_FROM_NAME : 'System Administrator';

        $emailSubject = '[Student Support] ' . htmlspecialchars($subject);
        $emailBody = "
            <h3>New Support Request</h3>
            <p><strong>Student Name:</strong> " . htmlspecialchars($studentName) . "</p>
            <p><strong>Reply-To Email:</strong> " . htmlspecialchars($studentEmail) . "</p>
            <p><strong>Topic:</strong> " . htmlspecialchars($subject) . "</p>
            <hr>
            <p><strong>Message:</strong></p>
            <p>" . nl2br(htmlspecialchars($message)) . "</p>
        ";

        try {
            $isSent = MailService::send($adminEmail, $adminName, $emailSubject, $emailBody);

            if ($isSent) {
                $_SESSION['support_success'] = 'Your message has been sent to the system administrator.';
            } else {
                $_SESSION['support_error'] = 'Unable to send your message right now. Please try again later.';
            }
        } catch (Exception $ex) {
            $_SESSION['support_error'] = 'Mail error: ' . $ex->getMessage();
        }

        header('Location: ' . ROOT_URL . 'author/support');
        exit();
    }

    public function edit($id)
    {
        if (!isAdmin()) {
            die("Bạn không có quyền quản trị tác giả.");
        }

        $authorModel = new Author();
        $author = $authorModel->getById($id);

        if (!$author) {
            die("Không tìm thấy tác giả.");
        }

        $this->renderView('author/edit', [
            'pageTitle' => 'Chỉnh sửa tác giả',
            'author'    => $author
        ]);
    }

    public function update($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            die("Phương thức truy cập không được hỗ trợ.");
        }

        if (!isAdmin()) {
            die("Bạn không có quyền quản trị tác giả.");
        }

        $authorModel = new Author();
        $author = $authorModel->getById($id);

        if (!$author) {
            die("Không tìm thấy tác giả.");
        }

        $userName = trim($_POST['user_name'] ?? '');

        if (empty($userName)) {
            die("Vui lòng nhập Username!");
        }

        // Giữ nguyên full_name và email hiện tại trong DB
        $data = [
            'full_name' => $author['full_name'],
            'email'     => $author['email'],
            'user_name' => htmlspecialchars($userName)
        ];

        $result = $authorModel->update($id, $data);

        if ($result) {
            // Cập nhật lại tên hiển thị trên header nếu đang sửa chính tài khoản đang đăng nhập
            if (!empty($_SESSION['user_id']) && (int)$_SESSION['user_id'] === (int)$id) {
                $_SESSION['username'] = $userName;
            }

            header('Location: ' . ROOT_URL . 'author/getAll');
            exit();
        } else {
            echo "Đã xảy ra lỗi trong quá trình cập nhật.";
        }
    }

    public function delete($id)
    {
        header('Content-Type: application/json');

        if (!isAdmin()) {
            echo json_encode([
                'success' => false,
                'message' => 'Bạn không có quyền xóa tác giả.'
            ]);
            exit();
        }

        $authorModel = new Author();
        $author = $authorModel->getById($id);

        if (!$author) {
            echo json_encode([
                'success' => false,
                'message' => 'Không tìm thấy tác giả.'
            ]);
            exit();
        }

        if (defined('MAIL_USERNAME') && strcasecmp($author['email'], MAIL_USERNAME) === 0) {
            echo json_encode([
                'success' => false,
                'message' => 'Không thể xóa tài khoản quản trị viên.'
            ]);
            exit();
        }

        $fullName = htmlspecialchars($author['full_name']);
        $email    = htmlspecialchars($author['email']);
        $userName = htmlspecialchars($author['user_name']);

        $html = "
            <div class='p-2'>
                <p>Are you sure bro?</p>
                <ul class='list-group mb-3'>
                    <li class='list-group-item'><strong>Full Name:</strong> {$fullName}</li>
                    <li class='list-group-item'><strong>Username:</strong> {$userName}</li>
                    <li class='list-group-item'><strong>Email:</strong> {$email}</li>
                </ul>
                <div class='col-md-12' style='text-align: center'>
                    <button type='button' class='btn btn-danger' onclick='deleteAuthor({$author['id']})'>Delete</button>
                </div>
            </div>
        ";

        echo json_encode([
            'success' => true,
            'html'    => $html
        ]);
        exit();
    }

    public function deleteById($id = null)
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isAdmin()) {
            echo json_encode([
                'success' => false,
                'message' => 'Bạn không có quyền thực hiện thao tác này.'
            ]);
            exit();
        }

        try {
            $authorModel = new Author();
            $author = $authorModel->getById($id);

            if (!$author) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Không tìm thấy tác giả.'
                ]);
                exit();
            }

            if (defined('MAIL_USERNAME') && strcasecmp($author['email'], MAIL_USERNAME) === 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Không thể xóa tài khoản quản trị viên.'
                ]);
                exit();
            }

            if ($authorModel->delete($id)) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Không thể xóa tác giả.'
                ]);
            }
        } catch (\PDOException $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Không thể xóa tác giả này vì đang có bài review liên kết.'
            ]);
        }
        exit();
    }
}
