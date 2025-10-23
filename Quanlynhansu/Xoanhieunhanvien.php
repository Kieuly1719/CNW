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
    <title>Xóa nhiều nhân viên</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .delete-form { margin-top: 20px; }
        .delete-btn { background-color: #dc3545; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Xóa nhiều nhân viên cùng lúc</h2>

    <?php
    require 'db_connect.php';

    // Xử lý khi form xóa được gửi đi
    if (isset($_POST['delete_selected'])) {
        if (!empty($_POST['nhanvien_ids'])) {
            $ids_to_delete = $_POST['nhanvien_ids'];
            // Tạo chuỗi placeholder (?, ?, ?) cho câu lệnh SQL
            $placeholders = implode(',', array_fill(0, count($ids_to_delete), '?'));
            // Tạo chuỗi loại dữ liệu (i, i, i)
            $types = str_repeat('s', count($ids_to_delete));
            
            $sql = "DELETE FROM nhanvien WHERE IDNV IN ($placeholders)";
            $stmt = $conn->prepare($sql);
            // bind_param cần truyền các biến theo tham chiếu
            $stmt->bind_param($types, ...$ids_to_delete);
            $stmt->execute();
            
            echo "<p style='color: green;'>Đã xóa " . $stmt->affected_rows . " nhân viên thành công!</p>";
            $stmt->close();
        } else {
            echo "<p style='color: red;'>Bạn chưa chọn nhân viên nào để xóa.</p>";
        }
    }

    // Hiển thị danh sách nhân viên
    $sql = "SELECT * FROM nhanvien";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<form class='delete-form' action='Xoanhieunhanvien.php' method='POST' onsubmit='return confirm(\"Bạn có chắc chắn muốn xóa các nhân viên đã chọn?\");'>";
        echo "<table>";
        echo "<thead><tr><th><input type='checkbox' id='select-all'></th><th>IDNV</th><th>Họ tên</th><th>Địa chỉ</th></tr></thead>";
        echo "<tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td><input type='checkbox' name='nhanvien_ids[]' value='" . htmlspecialchars($row["IDNV"]) . "'></td>";
            echo "<td>" . htmlspecialchars($row["IDNV"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["Hoten"]) . "</td>";
            echo "<td>" . htmlspecialchars($row["Diachi"]) . "</td>";
            echo "</tr>";
        }
        echo "</tbody></table>";
        echo "<br><input type='submit' name='delete_selected' class='delete-btn' value='Xóa các nhân viên đã chọn'>";
        echo "</form>";
    } else {
        echo "Không có nhân viên nào.";
    }
    
    $conn->close();
    ?>

<script>
// JavaScript để chọn/bỏ chọn tất cả checkbox
document.getElementById('select-all').onclick = function() {
    var checkboxes = document.getElementsByName('nhanvien_ids[]');
    for (var checkbox of checkboxes) {
        checkbox.checked = this.checked;
    }
}
</script>

</body>
</html>