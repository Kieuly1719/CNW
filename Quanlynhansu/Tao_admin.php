<?php
require 'db_connect.php';

$username = 'user02';
$password = 'abc123'; 

// Mã hóa mật khẩu
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Kiểm tra xem user đã tồn tại chưa
$sql_check = "SELECT username FROM admin WHERE username = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("s", $username);
$stmt_check->execute();
$result = $stmt_check->get_result();

if ($result->num_rows > 0) {
    $sql_update = "UPDATE admin SET password = ? WHERE username = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("ss", $hashed_password, $username);
    if ($stmt_update->execute()) {
        echo "Đã cập nhật mật khẩu thành công cho người dùng '<b>$username</b>'.";
    } else {
        echo "Lỗi khi cập nhật mật khẩu: " . $stmt_update->error;
    }
    $stmt_update->close();
} else {
    $sql_insert = "INSERT INTO admin (username, password) VALUES (?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ss", $username, $hashed_password);
    if ($stmt_insert->execute()) {
        echo "Đã tạo người dùng '<b>$username</b>' với mật khẩu đã mã hóa thành công.";
    } else {
        echo "Lỗi khi tạo người dùng: " . $stmt_insert->error;
    }
    $stmt_insert->close();
}

$stmt_check->close();
$conn->close();

echo "<br>Bây giờ bạn có thể xóa file này đi.";
?>