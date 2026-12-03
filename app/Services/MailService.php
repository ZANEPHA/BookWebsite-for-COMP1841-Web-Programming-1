<?php
namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService {

    /**
     * Hàm gửi email sử dụng PHPMailer
     * 
     * @param string $toEmail Địa chỉ người nhận
     * @param string $toName  Tên người nhận
     * @param string $subject Tiêu đề email
     * @param string $body    Nội dung email (Hỗ trợ HTML)
     * @param array  $attachments Mảng chứa đường dẫn file đính kèm (nếu có)
     * @return bool
     */
    public static function send($toEmail, $toName, $subject, $body, $attachments = []) {
        $mail = new PHPMailer(true);

        try {
            // 1. CẤU HÌNH SERVER SMTP
            $mail -> isSMTP();
            $mail -> Host       = MAIL_HOST;
            $mail -> SMTPAuth   = true;
            $mail -> Username   = MAIL_USERNAME;
            $mail -> Password   = MAIL_PASSWORD;
            $mail -> SMTPSecure = PHPMailer:: ENCRYPTION_STARTTLS; // Hoặc ENCRYPTION_SMTPS nếu dùng cổng 465
            $mail -> Port       = MAIL_PORT;
            $mail -> CharSet    = 'UTF-8'; // Đảm bảo tiếng Việt không bị lỗi font

            // 2. THÔNG TIN NGƯỜI GỬI VÀ NGƯỜI NHẬN
            $mail -> setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
            $mail -> addAddress($toEmail, $toName);

            // 3. FILE ĐÍNH KÈM (Nếu có)
            if (!empty($attachments)) {
                foreach($attachments as $filePath) {
                    if (file_exists($filePath)) {
                        $mail -> addAttachment($filePath);
                    }
                }
            }

            // 4. NỘI DUNG EMAIL
            $mail -> isHTML(true); // Gửi dưới dạng HTML
            $mail -> Subject = $subject;
            $mail -> Body    = $body;
            // Phiên bản chữ thuần cho các trình đọc email không hỗ trợ HTML
            $mail -> AltBody = strip_tags($body);

            // 5. THỰC THI GỬI
            return $mail -> send();

        } catch (Exception $e) {
            // Ghi log lỗi vào file nếu gửi thất bại để kiểm tra
            error_log("Lỗi gửi Email: {$mail->ErrorInfo}");
            return false;
        }
    }
}
?>