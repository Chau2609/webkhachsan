<?php
/* ========================================
   ĐĂNG NHẬP NGƯỜI DÙNG & ADMIN
   ======================================== */
if (isset($_POST['login_home'])) {
	$taikhoan = $_POST['email_login'];
	$matkhau = $_POST['password_login'];

	// Lấy thông tin admin (role = 1)
	$select_admin = mysqli_query($mysqli, "SELECT * FROM quanli_user WHERE role='1' ");
	$row_admin = mysqli_fetch_array($select_admin);
	$row_email = $row_admin['user_email'];
	$row_password = $row_admin['user_password'];

	// Kiểm tra nhập đầy đủ
	if ($taikhoan == '' || $matkhau  == '') {
		echo "<script> alert('Vui lòng nhập đầy đủ tài khoản và password')  </script>";
	} else {
		// Đăng nhập admin
		if (($taikhoan == $row_email) && ($matkhau == $row_password)) {
			$_SESSION['admin_home'] = $row_admin['role'];
			$_SESSION['login_email'] = $row_admin['user_email'];
			$_SESSION['login_name'] = $row_admin['user_name'];
			$_SESSION['login_id'] = $row_admin['user_id'];
			echo "<script> alert('Xin chào Admin bạn đã đăng nhập thành công.'); </script>";
		} else {
			// Đăng nhập người dùng thường
			$sql_select_user = mysqli_query($mysqli, "SELECT * FROM quanli_user 
				WHERE user_email= '$taikhoan' AND user_password ='$matkhau' LIMIT 1");
			$count = mysqli_num_rows($sql_select_user);
			$row_dangnhap = mysqli_fetch_array($sql_select_user);
			if ($count > 0) {
				$_SESSION['login_home'] = $row_dangnhap['user_email'];
				$_SESSION['login_name'] = $row_dangnhap['user_name'];
				$_SESSION['login_id'] = $row_dangnhap['user_id'];
				$_SESSION['user_code'] = $row_dangnhap['user_code'];

				$login_name = $_SESSION['login_name'];
				echo "<script> alert('Xin chào $login_name bạn đã đăng nhập thành công.'); window.location.href = 'index.php'; </script>";
			} else {
				echo "<script> alert('Tài khoản hoặc mật khẩu sai') </script>";
			}
		}
	}
}

/* ========================================
   ĐĂNG KÝ NGƯỜI DÙNG MỚI
   ======================================== */
elseif (isset($_POST['register'])) {
	$name = $_POST['register_name'];
	$email = $_POST['register_email'];
	$phone = $_POST['register_phone'];
	$address = $_POST['register_address'];
	$password = $_POST['register_password'];
	$user_code = 0;

	// Kiểm tra nhập đủ thông tin
	if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($password)) {
		echo "<script> alert('Vui lòng nhập đầy đủ thông tin đăng ký') </script>";
	} else {
		// Thêm người dùng vào CSDL
		$sql_user_insert = mysqli_query($mysqli, "INSERT INTO quanli_user(user_name, user_code, user_email, user_phone, user_address, user_password) 
			values ('$name', $user_code, '$email', '$phone', '$address', '$password')");

		if ($sql_user_insert) {
			echo "<script> alert('Đăng ký thành công \n Mời bạn đăng nhập'); window.location.href = 'index.php'; </script>";
		} else {
			echo "<script> alert('Đăng ký thất bại.') </script>";
		}
	}
}

/* ========================================
ĐĂNG XUẤT
   ======================================== */
if (isset($_GET['logout']) && $_GET['logout'] === '1') {
	unset($_SESSION['login_home']);
	unset($_SESSION['login_name']);
	unset($_SESSION['login_id']);
	unset($_SESSION['user_code']);
	unset($_SESSION['admin_home']);
	echo "<script> alert('Đăng xuất thành công.'); window.location.href = 'index.php'; </script>";
	exit;
}

/* ========================================
   TÌM KIẾM + AI GỢI Ý THEO TỪNG CHỮ CÁI/SỐ (REAL-TIME)
   ======================================== */
if (isset($_POST['query'])) {
    $query = trim($_POST['query']);
    $output = '';

    /* ---- GỢI Ý TỪ CƠ SỞ DỮ LIỆU  ---- */
    if (strlen($query) >= 1) {
        $sql = "SELECT product_name FROM product WHERE product_name LIKE ? LIMIT 8";
        $stmt = $mysqli->prepare($sql);
        $like = "%$query%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $output .= "<a href='index.php?quanli=timkiem&seach_product=" . urlencode($row['product_name']) . "' class='list-group-item list-group-item-action text-primary py-2'>
                <i class='fas fa-bed'></i> " . highlight_match($row['product_name'], $query) . "
            </a>";
        }
        $stmt->close();
    }

    /* ----  GỢI Ý TỪ AI ---- */
    if (strlen($query) >= 2) {
        $ai_suggestions = get_ai_suggestions_free($query);
        foreach ($ai_suggestions as $suggestion) {
            $output .= "<a href='index.php?quanli=timkiem&seach_product=" . urlencode($suggestion) . "' class='list-group-item list-group-item-action text-success py-2' style='font-style:italic;'>
                <i class='fas fa-robot'></i> AI gợi ý: " . highlight_match($suggestion, $query) . "
            </a>";
        }
    }

    echo $output ?: "<div class='list-group-item text-muted py-2'>Không có gợi ý</div>";
    exit;
}

/* ========================================
   HÀM TÔ MÀU TỪ KHÓA TÌM KIẾM
   ======================================== */
function highlight_match($text, $query) {
    return preg_replace('/(' . preg_quote($query, '/') . ')/i', '<strong style="color:#007bff;">$1</strong>', $text);
}

/* ========================================
   AI GỢI Ý PHÒNG - DÙNG HUGGING FACE API 
   ======================================== */
function get_ai_suggestions_free($query) {
    $api_url = "https://api-inference.huggingface.co/models/mistralai/Mistral-7B-Instruct-v0.2";
    $prompt = "Gợi ý 3 tên phòng khách sạn phù hợp với từ khóa: '$query'. Chỉ trả về tên, mỗi tên 1 dòng, không số thứ tự, không giải thích.";

    $data = [
        "inputs" => $prompt,
        "parameters" => [
            "max_new_tokens" => 80,
            "temperature" => 0.7,
            "return_full_text" => false
        ]
    ];

    $ch = curl_init($api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_TIMEOUT, 8);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code !== 200) {
        return ["Phòng giường đơn", "Phòng giường đôi"];
    }

    $json = json_decode($response, true);
    $text = $json[0]['generated_text'] ?? '';
    $lines = array_filter(array_map('trim', preg_split('/[\n\r]+/', $text)));
    return array_slice($lines, 0, 3);
}
?>

<!-- ========================================
     PHẦN GIAO DIỆN HEADER TRÊN CÙNG
     ======================================== -->
<div class="agile-main-top">
    <div class="container-fluid">
        <div class="row main-top-w3l py-2">
            <div class="col-lg-4 header-most-top d-flex align-items-center gap-2">
                <img src="images/logo1.png" style="width:40px; height:40px; border-radius:50%;" alt="">
                <p class="text-white text-lg-left text-center mb-0">Đặt Phòng Online</p>
            </div>
            <div class="col-lg-8 header-right mt-lg-0 mt-2">
                <ul>
                    <li class="text-center border-right text-white">
                        <a href="index.php?quanli=dondamua" class="text-white">
                            <i class="fas fa-file-alt mr-2"></i>Đơn đặt phòng</a>
                    </li>
                    <li class="text-center border-right text-white">
                        <i class="fas fa-phone mr-2"></i> 0123456789
                    </li>
                   <?php if (!isset($_SESSION['login_home']) && !isset($_SESSION['admin_home'])): ?>
                    <li class="text-center border-right text-white">
                        <a href="#" data-toggle="modal" data-target="#loginModal" class="text-white">
                            <i class="fas fa-sign-in-alt mr-2"></i> Đăng nhập </a>
                    </li>
                    <li class="text-center text-white">
                        <a href="#" data-toggle="modal" data-target="#registerModal" class="text-white">
                            <i class="fas fa-user-plus mr-2"></i>Đăng ký </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- ========================================
     MODAL ĐĂNG NHẬP 
     ======================================== -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:18px; overflow:hidden; box-shadow:0 15px 35px rgba(0,0,0,0.2); border:none;">
<div class="modal-header text-white" style="background: linear-gradient(135deg, #CD7054); border-top-left-radius:18px; border-top-right-radius:18px;">
                <h5 class="modal-title font-weight-bold text-white" id="registerModalLabel">
                    <i class="fas fa-user-plus mr-2"></i> Đăng Nhập
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <form method="post" action="">
                    <div class="form-group mb-3">
                        <label class="font-weight-medium"><i class="fas fa-envelope text-primary mr-1"></i> Email</label>
                        <input type="email" name="email_login" id="email_login" class="form-control form-control-lg" placeholder="you@example.com" required 
                               style="border-radius:12px; padding:12px 16px; font-size:15px; border:1px solid #ced4da;">
                    </div>
                    <div class="form-group mb-4">
                        <label class="font-weight-medium"><i class="fas fa-lock text-primary mr-1"></i> Mật khẩu</label>
                        <input type="password" name="password_login" id="password_login" class="form-control form-control-lg" placeholder="••••••••" required 
                               style="border-radius:12px; padding:12px 16px; font-size:15px; border:1px solid #ced4da;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="index.php?quanli=quenmatkhau" class="text-primary small font-weight-medium">Quên mật khẩu?</a>
                    </div>
                    <button type="submit" name="login_home" class="btn btn-primary btn-lg btn-block font-weight-bold" 
                            style="border-radius:12px; padding:12px; font-size:16px; background: linear-gradient(135deg, #CD7054); border:none;">
                        <i class="fas fa-sign-in-alt mr-1"></i> Đăng Nhập
                    </button>
                </form>
            </div>
            <div class="modal-footer bg-light justify-content-center border-0 py-3">
                <p class="mb-0 text-muted small">Chưa có tài khoản? 
                    <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#registerModal" class="text-primary font-weight-bold">
                        Đăng ký ngay
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- ========================================
     MODAL ĐĂNG KÝ
     ======================================== -->
<div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="registerModalLabel" aria-hidden="true">
<div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content" style="border-radius:18px; overflow:hidden; box-shadow:0 15px 35px rgba(0,0,0,0.2); border:none;">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #CD7054); border-top-left-radius:18px; border-top-right-radius:18px;">
                <h5 class="modal-title font-weight-bold text-white" id="registerModalLabel">
                    <i class="fas fa-user-plus mr-2"></i> Đăng Ký Tài Khoản
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="form-group mb-3">
                        <label class="font-weight-medium"><i class="fas fa-user text-primary mr-1"></i> Họ tên</label>
                        <input type="text" class="form-control form-control-lg" placeholder="Nguyễn Văn A" name="register_name" required 
                               style="border-radius:12px; padding:12px 16px; font-size:15px;">
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-medium"><i class="fas fa-envelope text-primary mr-1"></i> Email</label>
                        <input type="email" class="form-control form-control-lg" placeholder="you@example.com" name="register_email" required 
                               style="border-radius:12px; padding:12px 16px; font-size:15px;">
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-medium"><i class="fas fa-phone text-primary mr-1"></i> Số điện thoại</label>
                        <input type="text" class="form-control form-control-lg" placeholder="0123456789" name="register_phone" required 
                               style="border-radius:12px; padding:12px 16px; font-size:15px;">
                    </div>
                    <div class="form-group mb-3">
                        <label class="font-weight-medium"><i class="fas fa-map-marker-alt text-primary mr-1"></i> Địa chỉ</label>
                        <input type="text" class="form-control form-control-lg" placeholder="123 Đường ABC, TP.HCM" name="register_address" required 
                               style="border-radius:12px; padding:12px 16px; font-size:15px;">
                    </div>
                    <div class="form-group mb-4">
                        <label class="font-weight-medium"><i class="fas fa-lock text-primary mr-1"></i> Mật khẩu</label>
                        <input type="password" class="form-control form-control-lg" placeholder="Tạo mật khẩu mạnh" name="register_password" required
style="border-radius:12px; padding:12px 16px; font-size:15px;">
                    </div>
                    <button type="submit" name="register" class="btn btn-primary btn-lg btn-block font-weight-bold" 
                            style="border-radius:12px; padding:12px; font-size:16px; background: linear-gradient(135deg, #CD7054); border:none;">
                        <i class="fas fa-check mr-1"></i> Đăng Ký Ngay
                    </button>
                </form>
            </div>
            <div class="modal-footer bg-light justify-content-center border-0 py-3">
                <p class="mb-0 text-muted small">Đã có tài khoản? 
                    <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#loginModal" class="text-primary font-weight-bold">
                        Đăng nhập
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- ========================================
     HEADER CHÍNH - THANH TÌM KIẾM + GIỎ HÀNG + USER
     ======================================== -->
<div class="header-bot">
    <div class="container">
        <div class="row header-bot_inner_wthreeinfo_header_mid d-flex align-items-center justify-content-between">
            <div class="col-md-3 logo_agile">
                <a class="text-center" href="index.php">
                    <img src="images/logo1.png" style="z-index: 1000; border-radius:50%;" class="img-fluid" alt="">
                </a>
            </div>
            <div class="col-md-9 header mt-4 mb-md-0 mb-5">
                <div class="row d-flex align-items-center">
                    <!-- THANH TÌM KIẾM VỚI AI GỢI Ý -->
                    <div class="col-9 position-relative">
                        <form class="form-inline" action="index.php?quanli=timkiem" method="post">
                            <input type="search" id="searchInput" name="seach_product" placeholder="Tìm phòng ngay ( AI gợi ý)..." autocomplete="off" required 
                                   style="width:100%; padding:12px 50px 12px 15px; border-radius:999px; border:1px solid #ddd; box-shadow:0 2px 8px rgba(0,0,0,0.1); font-size:16px; outline:none;">
                            <button type="submit" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:#007bff; color:#fff; border:none; width:36px; height:36px; border-radius:50%; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                                <i class="fas fa-search"></i>
                            </button>
                            <div id="suggestionBox" style="display:none; position:absolute; top:100%; left:0; width:100%; max-height:320px; overflow-y:auto; background:#fff; border:1px solid #ddd; border-radius:12px; box-shadow:0 8px 20px rgba(0,0,0,0.15); z-index:3000; margin-top:5px; padding:8px 0;"></div>
                        </form>
                    </div>
<!-- GIỎ HÀNG -->
                    <?php 
                        $sql_cart = mysqli_query($mysqli, "SELECT * FROM cart");
                        $countCart = mysqli_num_rows($sql_cart);
                    ?>
                    <div class="col-1 text-center">
                        <form action="?quanli=giohang" method="post">
                            <input type="hidden" name="cmd" value="_cart">
                            <input type="hidden" name="display" value="1">
                            <button style="background:none; border:none; position:relative; font-size:20px;" type="submit">
                                <i class="fas fa-shopping-cart"></i>
                                <span style="position:absolute; top:-8px; right:-12px; background:#e74c3c; color:#fff; border-radius:50%; width:20px; height:20px; font-size:12px; display:flex; align-items:center; justify-content:center;"><?php echo $countCart ?></span>
                            </button>
                        </form>
                    </div>

                    <!-- USER DROPDOWN -->
                    <div class="col-1 text-center">
                        <?php if (isset($_SESSION['login_home']) || isset($_SESSION['admin_home'])) : ?>
                            <div class="dropdown" style="position:relative;">
                                <button class="btn-user" style="background:none; border:none; cursor:pointer; display:flex; align-items:center; gap:6px; font-size:16px;">
                                    <img src="./images/user1.png" width="34px" style="border-radius:50%; border:2px solid #007bff;">
                                    <?php 
                                    if(isset($_SESSION['login_home'])) {
                                        $username = strstr($_SESSION['login_home'], "@", true);
                                        echo $username ?: 'User';
                                    } else echo 'ADMIN';
                                    ?>
                                </button>
                                <div class="dropdown-menu" style="display:none; position:absolute; right:0; background:#fff; border:1px solid #ddd; border-radius:12px; padding:12px; min-width:180px; box-shadow:0 8px 20px rgba(0,0,0,0.1); z-index:3000;">
                                    <a class="dropdown-item py-2" href="?quanli=userinfor"><i class="fas fa-user mr-2"></i> Hồ sơ</a>
                                    <a class="dropdown-item py-2" href="?quanli=dondamua"><i class="fas fa-file-alt mr-2"></i> Đơn đặt phòng</a>
                                    <hr class="my-2">
                                    <a class="dropdown-item py-2 text-danger" href="?logout=1"><i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất</a>
                                </div>
                            </div>
                        <?php else: ?>
<button onclick="alert('Vui lòng đăng nhập trước khi sử dụng chức năng này.');" style="background:none; border:none; font-size:20px;">
                                <i class="fas fa-user"></i>
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// ========================================
// TÌM KIẾM REAL-TIME VỚI AI GỢI Ý
// ========================================
let searchTimeout;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimeout);
    const query = this.value.trim();
    const box = document.getElementById('suggestionBox');

    if (query.length === 0) {
        box.style.display = 'none';
        return;
    }

    searchTimeout = setTimeout(() => {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", window.location.href, true);
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                if (xhr.status === 200 && xhr.responseText.trim() !== '') {
                    box.innerHTML = xhr.responseText;
                    box.style.display = 'block';
                } else {
                    box.style.display = 'none';
                }
            }
        };

        xhr.send("query=" + encodeURIComponent(query));
    }, 150);
});

// Ẩn hộp gợi ý khi click ngoài
document.addEventListener('click', function(e) {
    const searchInput = document.getElementById('searchInput');
    const suggestionBox = document.getElementById('suggestionBox');
    if (!searchInput.contains(e.target) && !suggestionBox.contains(e.target)) {
        suggestionBox.style.display = 'none';
    }
});

// Dropdown user
document.querySelectorAll('.btn-user').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation();
        const menu = this.nextElementSibling;
        const isVisible = menu.style.display === 'block';
        document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
        menu.style.display = isVisible ? 'none' : 'block';
    });
});

document.addEventListener('click', function() {
    document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
});
</script>