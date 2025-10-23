<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm nhân viên</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .search-form { margin-bottom: 20px; }
        .search-form input[type="text"] { padding: 8px; width: 300px; }
        .search-form input[type="submit"] { padding: 8px 15px; }
    </style>
</head>
<body>

    <h2>Tìm kiếm nhân viên</h2>

    <div class="search-form">
        <form action="Timkiemnv.php" method="GET">
            <input type="text" name="searchTerm" placeholder="Nhập tên hoặc địa chỉ nhân viên..." 
                   value="<?php echo isset($_GET['searchTerm']) ? htmlspecialchars($_GET['searchTerm']) : ''; ?>">
            <input type="submit" value="Tìm kiếm">
        </form>
    </div>

    <?php
    // Chỉ thực hiện tìm kiếm nếu có searchTerm được gửi lên
    if (isset($_GET['searchTerm']) && !empty(trim($_GET['searchTerm']))) {
        require 'db_connect.php';

        $searchTerm = $_GET['searchTerm'];
        $searchQuery = "%" . $searchTerm . "%";

        // Sử dụng prepared statement
        $sql = "SELECT * FROM nhanvien WHERE Hoten LIKE ? OR Diachi LIKE ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $searchQuery, $searchQuery);
        $stmt->execute();
        $result = $stmt->get_result();
        
        echo "<h3>Kết quả tìm kiếm cho: '" . htmlspecialchars($searchTerm) . "'</h3>";

        if ($result->num_rows > 0) {
            echo "<table><thead><tr><th>IDNV</th><th>Họ tên</th><th>IDPB</th><th>Địa chỉ</th></tr></thead><tbody>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row["IDNV"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["Hoten"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["IDPB"]) . "</td>";
                echo "<td>" . htmlspecialchars($row["Diachi"]) . "</td>";
                echo "</tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<p>Không tìm thấy nhân viên nào phù hợp.</p>";
        }

        $stmt->close();
        $conn->close();
    }
    ?>

</body>
</html>