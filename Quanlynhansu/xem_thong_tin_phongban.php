<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin phòng ban</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .phongban-list { list-style: none; padding: 0; }
        .phongban-list li { margin: 5px 0; }
        .phongban-list a { text-decoration: none; color: #007bff; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Danh sách các phòng ban</h2>
    <ul class="phongban-list">
        <?php
        // Nhúng file kết nối CSDL
        require 'db_connect.php';

        // Lấy danh sách tất cả phòng ban
        $sql_pb = "SELECT * FROM phongban";
        $result_pb = $conn->query($sql_pb);

        if ($result_pb->num_rows > 0) {
            while($row_pb = $result_pb->fetch_assoc()) {
                // Mỗi phòng ban là một link, truyền IDPB qua URL
                echo '<li><a href="xem_thong_tin_pb.php?idpb=' . urlencode($row_pb["IDPB"]) . '">' . htmlspecialchars($row_pb["TenPB"]) . '</a></li>';
            }
        } else {
            echo "<li>Chưa có phòng ban nào.</li>";
        }
        ?>
    </ul>

    <hr>

    <?php
    // Kiểm tra xem người dùng có click vào một phòng ban cụ thể không
    if (isset($_GET['idpb']) && !empty($_GET['idpb'])) {
        $idpb = $_GET['idpb'];

        // Sử dụng prepared statement để chống SQL injection
        $sql_nv = "SELECT nv.*, pb.TenPB 
                   FROM nhanvien nv 
                   JOIN phongban pb ON nv.IDPB = pb.IDPB 
                   WHERE nv.IDPB = ?";
        
        $stmt = $conn->prepare($sql_nv);
        $stmt->bind_param("s", $idpb); // "s" vì IDPB của bạn là VARCHAR
        $stmt->execute();
        $result_nv = $stmt->get_result();

        if ($result_nv->num_rows > 0) {
            // Lấy tên phòng ban để hiển thị tiêu đề
            $first_row = $result_nv->fetch_assoc();
            echo "<h3>Nhân viên thuộc phòng ban: " . htmlspecialchars($first_row['TenPB']) . "</h3>";
            
            // Bắt đầu bảng
            echo "<table><thead><tr><th>IDNV</th><th>Họ tên</th><th>Địa chỉ</th></tr></thead><tbody>";
            
            // In dòng đầu tiên
            echo "<tr>";
            echo "<td>" . htmlspecialchars($first_row["IDNV"]) . "</td>";
            echo "<td>" . htmlspecialchars($first_row["Hoten"]) . "</td>";
            echo "<td>" . htmlspecialchars($first_row["Diachi"]) . "</td>";
            echo "</tr>";

            // In các dòng còn lại
            while($row_nv = $result_nv->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row_nv["IDNV"]) . "</td>";
                echo "<td>" . htmlspecialchars($row_nv["Hoten"]) . "</td>";
                echo "<td>" . htmlspecialchars($row_nv["Diachi"]) . "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<h3>Không có nhân viên nào trong phòng ban này.</h3>";
        }
        $stmt->close();
    }
    // Đóng kết nối
    $conn->close();
    ?>

</body>
</html>