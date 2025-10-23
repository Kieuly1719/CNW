<?php
// Bắt đầu session ở đầu file
session_start();

// Nếu đã đăng nhập rồi, chuyển hướng đến trang dashboard
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("location: dashboard.php");
    exit;
}

require 'db_connect.php';
$login_err = '';

// Xử lý dữ liệu khi form được gửi đi
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $sql = "SELECT username, password FROM admin WHERE username = ?";
        
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("s", $username);
            
            if ($stmt->execute()) {
                $stmt->store_result();
                
                // Kiểm tra xem username có tồn tại không
                if ($stmt->num_rows == 1) {
                    $stmt->bind_result($username, $hashed_password);
                    if ($stmt->fetch()) {
                        // So sánh mật khẩu đã nhập với mật khẩu đã mã hóa trong CSDL
                        if (password_verify($password, $hashed_password)) {
                            // Mật khẩu chính xác, bắt đầu một session mới
                            session_start();
                            
                            // Lưu dữ liệu vào biến session
                            $_SESSION["loggedin"] = true;
                            $_SESSION["username"] = $username;                            
                            
                            // Chuyển hướng người dùng đến trang dashboard
                            header("location: dashboard.php");
                        } else {
                            $login_err = "Sai tên đăng nhập hoặc mật khẩu.";
                        }
                    }
                } else {
                    $login_err = "Sai tên đăng nhập hoặc mật khẩu.";
                }
            } else {
                echo "Đã xảy ra lỗi. Vui lòng thử lại sau.";
            }
            $stmt->close();
        }
    } else {
        $login_err = "Vui lòng nhập tên đăng nhập và mật khẩu.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .wrapper { width: 360px; padding: 20px; background-color: #fff; border-radius: 5px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 8px; box-sizing: border-box; }
        .btn { display: block; width: 100%; padding: 10px; background-color: #007bff; color: white; border: none; text-align: center; cursor: pointer; }
        .error { color: red; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <h2>Đăng nhập Admin</h2>
        <form action="Login.php" method="post">
            <div class="form-group">
                <label>Tên đăng nhập</label>
                <input type="text" name="username" required>
            </div>    
            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <input type="submit" class="btn" value="Đăng nhập">
            </div>
            <?php 
            if(!empty($login_err)){
                echo '<div class="error">' . $login_err . '</div>';
            }        
            ?>
        </form>
    </div>    
</body>
</html>