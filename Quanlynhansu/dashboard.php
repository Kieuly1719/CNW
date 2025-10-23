<?php
// Bắt đầu session và kiểm tra đăng nhập
session_start();

// Nếu chưa đăng nhập, chuyển hướng về trang login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: Login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang quản trị</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .page-header { text-align: center; margin-bottom: 20px; }
        .page-header h1 { margin: 0; }
        .page-header a { color: #dc3545; }
        .dashboard-links { list-style: none; padding: 0; text-align: center; }
        .dashboard-links li { margin: 15px 0; }
        .dashboard-links a { text-decoration: none; font-size: 1.2em; color: #007bff; }
    </style>
</head>
<body>
    <div class="page-header">
        <h1>Xin chào, <b><?php echo htmlspecialchars($_SESSION["username"]); ?></b>. Chào mừng tới trang quản trị.</h1>
        <a href="Logout.php">Đăng xuất</a>
    </div>

    <ul class="dashboard-links">
        <li><a href="Chennhanvien.php">Thêm nhân viên mới</a></li>
        <li><a href="Capnhappb.php">Cập nhật thông tin phòng ban</a></li>
        <li><a href="Xoanhanvien.php">Xóa một nhân viên</a></li>
        <li><a href="Xoanhieunhanvien.php">Xóa nhiều nhân viên</a></li>
    </ul>
</body>
</html>