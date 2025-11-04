<?php

namespace App\Controllers;

use App\Models\book;
use App\Controller;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class BookController extends Controller
{
    private $bookModel;

    public function __construct()
    {
        $this->bookModel = new book();
    }

    public function index()
    {
        session_start();

        if (!isset($_SESSION['currentUser'])) {
            header('Location: /user/signin.php');
            exit();
        }

        $books = $this->bookModel->getAllbooks();
        $this->render('books/book-list', ['books' => $books]);
    }

    public function show($id)
    {
        $book = $this->bookModel->getbookById($id);
        if ($book) {
            $this->render('books/book-form', ['book' => $book, 'action' => 'update']);
        } else {
            echo "Sách không tồn tại!";
        }
    }

    public function create()
    {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $book_name = trim($_POST['book_name']);
        $book_code = trim($_POST['book_code']);
        $price = trim($_POST['price']);
        $category_id = intval(trim($_POST['category_id']));
        $fileName = null;

        if ($category_id == 0) {
            echo "Category ID không hợp lệ!";
            exit();
        }

        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $targetDir = __DIR__ . '/../../public/img/';
            $fileName = basename($_FILES['image']['name']);
            $targetPath = $targetDir . $fileName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                echo "Error: Failed to upload image.";
                exit();
            }
        }

        try {
            if ($this->bookModel->createBook($book_name, $book_code, $price, $category_id, $fileName)) {
                header('Location: /book/index');
                exit();
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
            exit();
        }
    }

    $this->render('books/book-form', ['action' => 'create']);
    }

    public function update($id)
    {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $book_name = trim($_POST['book_name']);
        $book_code = trim($_POST['book_code']);
        $price = trim($_POST['price']);
        $category_id = trim($_POST['category_id']);
        $imagePath = trim($_POST['current_image']);

        echo "Category ID: $category_id";

        if ($category_id == '' || $category_id == '0') {
            echo "Category ID không hợp lệ!";
            exit();
        }

        try {
            if ($this->bookModel->updateBook($id, $book_name, $book_code, $price, $category_id, $imagePath)) {
                header('Location: /book/index');
                exit();
            } else {
                echo "Failed to update book item.";
            }
        } catch (\Exception $e) {
            echo "Database Error: " . $e->getMessage();
        }
    }
    $book = $this->bookModel->getBookById($id);
    $this->render('books/book-form', ['book' => $book, 'action' => 'update']);
    }

    public function delete($id)
    {
        if ($this->bookModel->deletebook($id)) {
            header('Location: /book/index');
            exit();
        } else {
            echo "Failed to delete book item.";
        }
    }
    
    public function cart()
    {
        $this->render('books/cart', []);
    }
    
    public function favorite()
    {
        $this->render('books/favorite', []);
    }

    public function removecart($id)
{
    session_start(); // Khởi động session

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]); // Xóa sách khỏi giỏ hàng bằng `id`
        $_SESSION['success_message'] = 'Đã xóa sản phẩm khỏi giỏ hàng.';
    } else {
        $_SESSION['error_message'] = 'Sản phẩm không tồn tại trong giỏ hàng.';
    }

    header('Location: /book/cart'); // Quay lại trang giỏ hàng
    exit();
}

    public function addbook($bookId)
    {
        session_start();

        $book = $this->bookModel->getbookById($bookId);
    
        if (!$book) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Sách không tồn tại!'
            ]);
            exit();
        }

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    
        $found = false;
        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $book['id']) {
                $item['quantity'] += 1;
                $found = true;
                break;
            }
        }
    
        if (!$found) {
            $_SESSION['cart'][$book['id']] = [
                'id' => $book['id'],
                'name' => $book['book_name'],
                'price' => $book['price'],
                'category_id' => $book['category_id'],
                'quantity' => 1,
            ];
        }
    
        echo json_encode([
            'status' => 'success',
            'message' => 'Đã thêm vào giỏ hàng'
        ]);
        exit;
    }

    public function addfavorite($bookId)
    {
        session_start();

        $book = $this->bookModel->getBookById($bookId);

        if (!$book) {
            echo json_encode(['status' => 'error', 'message' => 'Sách không tồn tại!']);
            exit();
        }

        if (!isset($_SESSION['favorites'])) {
            $_SESSION['favorites'] = [];
        }

        if (isset($_SESSION['favorites'][$book['id']])) {
            echo json_encode(['status' => 'success', 'message' => 'Sách đã được thêm vào danh sách yêu thích!']);
            exit();
        }

        $_SESSION['favorites'][$book['id']] = [
            'id' => $book['id'],
            'name' => $book['book_name'],
            'price' => $book['price'],
            'category_id' => $book['category_id'],
            'image' => $book['image']
        ];

        echo json_encode(['status' => 'success', 'message' => 'Sách đã được thêm vào danh sách yêu thích!']);
        exit();
    }

    public function removefavorite($id)
    {
        session_start();
        if (isset($_SESSION['favorites'][$id])) {
            unset($_SESSION['favorites'][$id]);
            $_SESSION['success_message'] = 'Đã bỏ yêu thích sách.';
        } else {
            $_SESSION['error_message'] = 'Sách không tồn tại trong danh sách yêu thích của bạn.';
        }

        header('Location: /book/favorites');
        exit();
    }

    public function checkout()
    {
        session_start();

        if (empty($_SESSION['cart'])) {
            header('Location: /book/cart');
            exit();
        }

        $totalPrice = 0;
        foreach ($_SESSION['cart'] as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        include __DIR__ . '/../views/books/checkout.php';
    }


    public function payment()
    {
        session_start();
   
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'];
            $cardNumber = $_POST['cardNumber'];
            $expiryDate = $_POST['expiryDate'];
            $cvv = $_POST['cvv'];
            $gmail = $_POST['gmail'];
   
            if ($this->validateCard($cardNumber, $expiryDate, $cvv)) {
                if ($this->sendPaymentEmail($gmail, $name, $cardNumber, $expiryDate)) {
                    $_SESSION['success_message'] = 'Thanh toán thành công! Cảm ơn bạn đã mua hàng.';
                    unset($_SESSION['cart']);
                    header('Location: /book/checkout');
                    exit();
                } else {
                    $_SESSION['error_message'] = 'Thanh toán thành công, nhưng không thể gửi email xác nhận. Vui lòng kiểm tra lại email.';
                    header('Location: /book/checkout');
                    exit();
                }
            } else {
                $_SESSION['error_message'] = 'Thông tin thẻ không hợp lệ. Vui lòng kiểm tra lại.';
                header('Location: /book/checkout');
                exit();
            }
        }
    }

    private function sendPaymentEmail($gmail, $name, $cardNumber, $expiryDate)
    {
        require 'vendor/autoload.php';
   
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'omngunge1@gmail.com';
            $mail->Password = 'tbtr orjy jmkv mgnc';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('omngunge1@gmail.com', 'Group 8 Books Store');
            $mail->addAddress($gmail, $name);

            $mail->isHTML(true);
            $mail->Subject = 'Xac nhan thanh toan tu Group 8 Books Store';
            $mail->Body = "
                <h2>Chào $name,</h2>
                <p>Bạn đã thanh toán thành công đơn hàng của mình.</p>
                <p>Chi tiết thanh toán:</p>
                <ul>
                    <li>Số thẻ: **** **** **** " . substr($cardNumber, -4) . "</li>
                    <li>Ngày hết hạn: $expiryDate</li>
                    <li>Gmail nhận thông báo: $gmail</li>
                </ul>
                <p>Cảm ơn bạn đã mua sắm tại cửa hàng của chúng tôi!</p>
            ";
            $mail->AltBody = "Chào $name, bạn đã thanh toán thành công đơn hàng của mình.";
   
            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Không thể gửi email. Lỗi: {$mail->ErrorInfo}");
            return false;
        }
    }
    
    private function validateCard($cardNumber, $expiryDate, $cvv)
    {
        return true;
    }
}
?>
