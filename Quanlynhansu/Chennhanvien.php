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
    <title>Thêm nhân viên mới</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        .container { max-width: 500px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[type="submit"] { background-color: #28a745; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .message { padding: 10px; margin-top: 20px; border-radius: 5px; }
        .success { background-color: #d4edda; color: #155724; }
        .error { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="container">
    <h2>Thêm nhân viên mới</h2>

    <?php
    require 'db_connect.php';
    $message = '';

    // Xử lý khi form được gửi đi
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Lấy dữ liệu từ form, bao gồm cả IDNV
        $idnv = $_POST['idnv'];
        $hoten = $_POST['hoten'];
        $idpb = $_POST['idpb'];
        $diachi = $_POST['diachi'];

        // Kiểm tra xem các trường có rỗng không
        if (!empty($idnv) && !empty($hoten) && !empty($idpb) && !empty($diachi)) {
            // **BƯỚC KIỂM TRA ID TỒN TẠI**
            $sql_check = "SELECT IDNV FROM nhanvien WHERE IDNV = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("s", $idnv);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows > 0) {
                $message = "<div class='message error'>Lỗi: ID Nhân viên '$idnv' đã tồn tại! Vui lòng chọn một ID khác.</div>";
            } else {

                $sql = "INSERT INTO nhanvien (IDNV, Hoten, IDPB, Diachi) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                
                // **SỬA LẠI BIND_PARAM**
                // Thêm "i" cho kiểu integer của IDNV
                $stmt->bind_param("ssss", $idnv, $hoten, $idpb, $diachi);

                if ($stmt->execute()) {
                    $message = "<div class='message success'>Thêm nhân viên thành công!</div>";
                } else {
                    $message = "<div class='message error'>Lỗi: " . $stmt->error . "</div>";
                }
                $stmt->close();
            }
            $stmt_check->close();

        } else {
            $message = "<div class='message error'>Vui lòng điền đầy đủ thông tin.</div>";
        }
    }
    
    // Lấy danh sách phòng ban để hiển thị trong dropdown
    $phongban_options = "";
    $sql_pb = "SELECT * FROM phongban";
    $result_pb = $conn->query($sql_pb);
    if ($result_pb->num_rows > 0) {
        while($row_pb = $result_pb->fetch_assoc()) {
            $phongban_options .= "<option value='" . htmlspecialchars($row_pb['IDPB']) . "'>" . htmlspecialchars($row_pb['TenPB']) . "</option>";
        }
    }
    
    $conn->close();
    ?>

    <form action="Chennhanvien.php" method="POST">
        <div class="form-group">
            <label for="idnv">ID Nhân viên:</label>
            <input type="text" id="idnv" name="idnv" required>
        </div>
        <div class="form-group">
            <label for="hoten">Họ tên nhân viên:</label>
            <input type="text" id="hoten" name="hoten" required>
        </div>
        <div class="form-group">
            <label for="idpb">Phòng ban:</label>
            <select id="idpb" name="idpb" required>
                <option value="">-- Chọn phòng ban --</option>
                <?php echo $phongban_options; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="diachi">Địa chỉ:</label>
            <input type="text" id="diachi" name="diachi" required>
        </div>
        <input type="submit" value="Thêm nhân viên">
    </form>
    
    <?php echo $message; ?>
</div>

</body>
</html>