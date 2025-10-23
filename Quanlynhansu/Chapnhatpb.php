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
    <title>Cập nhật thông tin phòng ban</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        form { display: inline; }
        input[type="text"] { padding: 5px; }
        input[type="submit"] { padding: 5px 10px; cursor: pointer; }
    </style>
</head>
<body>

    <h2>Cập nhật thông tin phòng ban</h2>

    <?php
    require 'db_connect.php';

    // Xử lý cập nhật khi form được submit
    if (isset($_POST['update'])) {
        $idpb = $_POST['idpb'];
        $tenpb = $_POST['tenpb'];
        $mota = $_POST['mota'];

        $sql = "UPDATE phongban SET TenPB = ?, Mota = ? WHERE IDPB = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $tenpb, $mota, $idpb);
        $stmt->execute();
        $stmt->close();
    }

    // Lấy và hiển thị danh sách phòng ban
    $sql = "SELECT * FROM phongban";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<thead><tr><th>IDPB</th><th>Tên phòng ban</th><th>Mô tả</th><th>Hành động</th></tr></thead>";
        echo "<tbody>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<form action='Capnhanpb.php' method='POST'>";
            echo "<td>" . htmlspecialchars($row["IDPB"]) . "<input type='hidden' name='idpb' value='" . htmlspecialchars($row["IDPB"]) . "'></td>";
            echo "<td><input type='text' name='tenpb' value='" . htmlspecialchars($row["TenPB"]) . "'></td>";
            echo "<td><input type='text' name='mota' value='" . htmlspecialchars($row["Mota"]) . "'></td>";
            echo "<td><input type='submit' name='update' value='Cập nhật'></td>";
            echo "</form>";
            echo "</tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "Không có phòng ban nào.";
    }

    $conn->close();
    ?>

</body>
</html>