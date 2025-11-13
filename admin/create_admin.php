<?php
// Script tạo tài khoản admin - CHẠY MỘT LẦN RỒI XÓA FILE NÀY ĐI!

include('./connect.php');

// Thông tin tài khoản admin mặc định
$admin_email = "admin@admin.com";
$admin_password = "admin123";  // Mật khẩu gốc
$admin_name = "Administrator";
$admin_phone = "0123456789";
$admin_address = "Hà Nội";
$role = 1; // Role 1 = Admin

// Kiểm tra xem tài khoản admin đã tồn tại chưa
$check_sql = "SELECT * FROM quanly_taikhoan WHERE user_email = '$admin_email' OR role = '1' LIMIT 1";
$check_result = mysqli_query($mysqli, $check_sql);

if ($check_result && mysqli_num_rows($check_result) > 0) {
    $existing_admin = mysqli_fetch_array($check_result);
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Tài khoản Admin đã tồn tại</title>
        <meta charset='UTF-8'>
        <style>
            body { font-family: Arial; padding: 50px; background: #f0f0f0; }
            .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
            h1 { color: #28a745; }
            .info { background: #e9ecef; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
            .warning { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <h1>⚠️ Tài khoản Admin đã tồn tại!</h1>
            <div class='info'>
                <strong>Email:</strong> " . htmlspecialchars($existing_admin['user_email']) . "<br>
                <strong>Tên:</strong> " . htmlspecialchars($existing_admin['user_name']) . "<br>
                <strong>Role:</strong> " . ($existing_admin['role'] == 1 ? 'Admin' : 'Nhân viên') . "
            </div>
            <p>Bạn có thể sử dụng tài khoản này để đăng nhập.</p>
            <a href='loginadmin.php' class='btn'>Đi đến trang đăng nhập</a>
        </div>
    </body>
    </html>";
} else {
    // Tạo tài khoản admin mới
    $user_code = "ADMIN" . time();
    $hashed_password = md5($admin_password);
    
    $insert_sql = "INSERT INTO quanly_taikhoan (user_name, user_code, user_email, user_phone, user_address, user_password, role) 
                   VALUES ('$admin_name', '$user_code', '$admin_email', '$admin_phone', '$admin_address', '$hashed_password', '$role')";
    
    if (mysqli_query($mysqli, $insert_sql)) {
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Tạo tài khoản Admin thành công</title>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial; padding: 50px; background: #f0f0f0; }
                .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                h1 { color: #28a745; }
                .success { background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #28a745; }
                .info { background: #e9ecef; padding: 15px; border-radius: 5px; margin: 20px 0; }
                .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
                .warning { background: #fff3cd; padding: 15px; border-left: 4px solid #ffc107; margin: 20px 0; }
                .credentials { background: #fff; border: 2px solid #007bff; padding: 20px; border-radius: 5px; margin: 20px 0; }
                .credentials strong { color: #007bff; font-size: 18px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h1>✅ Tạo tài khoản Admin thành công!</h1>
                <div class='success'>
                    Tài khoản admin đã được tạo thành công trong database.
                </div>
                <div class='credentials'>
                    <h3>Thông tin đăng nhập:</h3>
                    <p><strong>Email:</strong> $admin_email</p>
                    <p><strong>Mật khẩu:</strong> $admin_password</p>
                </div>
                <div class='warning'>
                    <strong>⚠️ LƯU Ý BẢO MẬT:</strong><br>
                    - Vui lòng đổi mật khẩu sau khi đăng nhập!<br>
                    - Xóa file này (create_admin.php) sau khi sử dụng để tránh lỗ hổng bảo mật!
                </div>
                <a href='loginadmin.php' class='btn'>Đi đến trang đăng nhập Admin</a><br>
                <a href='../index.php' class='btn' style='background: #6c757d; margin-top: 10px;'>Về trang chủ</a>
            </div>
        </body>
        </html>";
    } else {
        echo "<!DOCTYPE html>
        <html>
        <head>
            <title>Lỗi tạo tài khoản</title>
            <meta charset='UTF-8'>
            <style>
                body { font-family: Arial; padding: 50px; background: #f0f0f0; }
                .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
                h1 { color: #dc3545; }
                .error { background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #dc3545; }
            </style>
        </head>
        <body>
            <div class='container'>
                <h1>❌ Lỗi tạo tài khoản</h1>
                <div class='error'>
                    Lỗi: " . mysqli_error($mysqli) . "
                </div>
            </div>
        </body>
        </html>";
    }
}

mysqli_close($mysqli);
?>

