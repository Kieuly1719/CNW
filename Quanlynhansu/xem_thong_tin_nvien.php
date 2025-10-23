<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thông tin nhân viên</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>

    <h2>Danh sách nhân viên</h2>

    <table>
        <thead>
            <tr>
                <th>IDNV</th>
                <th>Họ tên</th>
                <th>IDPB</th>
                <th>Địa chỉ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Nhúng file kết nối CSDL
            require 'db_connect.php';

            // Câu lệnh SQL để lấy tất cả nhân viên
            $sql = "SELECT * FROM nhanvien";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Lặp qua từng hàng dữ liệu và hiển thị
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row["IDNV"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["Hoten"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["IDPB"]) . "</td>";
                    echo "<td>" . htmlspecialchars($row["Diachi"]) . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Không có dữ liệu</td></tr>";
            }

            // Đóng kết nối
            $conn->close();
            ?>
        </tbody>
    </table>

</body>
</html>