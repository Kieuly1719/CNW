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
    <title>Xóa nhân viên</title>
     <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        a.delete-btn { color: #dc3545; text-decoration: none; }
    </style>
</head>
<body>

    <h2>Xóa nhân viên</h2>

    <?php
    require 'db_connect.php';

    // Xử lý xóa khi có IDNV được truyền qua URL
    if (isset($_GET['id_to_delete'])) {
        $idnv = $_GET['id_to_delete'];
        
        $sql = "DELETE FROM nhanvien WHERE IDNV = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $idnv); // "i" vì IDNV là kiểu INT
        $stmt->execute();
        
        echo "<p style='color: green;'>Đã xóa nhân viên có ID = " . htmlspecialchars($idnv) . " thành công!</p>";
        $stmt->close();
    }

    // Hiển thị danh sách nhân viên
    $sql = "SELECT * FROM nhanvien";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<thead><tr><th>IDNV</th><th>Họ tên</th><th>Địa chỉ</th><th>Hành động</th></tr></thead>";
        echo "<tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row["IDNV"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["Hoten"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["Diachi"]) . "</td>";
            // Link xóa sẽ tải lại trang với tham số id_to_delete
            echo "<td><a class='delete-btn' href='Xoanhanvien.php?id_to_delete=" . urlencode($row["IDNV"]) . "' onclick='return confirm(\"Bạn có chắc chắn muốn xóa nhân viên này?\");'>Xóa</a></td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "Không có nhân viên nào.";
    }
    
    $conn->close();
    ?>

</body>
</html>