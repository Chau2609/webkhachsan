<?php
// Kết nối database
$mysqli = new mysqli("localhost", "root", "", "webquanlykhachsan");
if ($mysqli->connect_errno) {
    echo "Không thể kết nối MySQL: " . $mysqli->connect_error;
    exit();
}

// Khởi tạo biến mặc định
$tukhoa = "";

// Nếu người dùng bấm nút tìm kiếm
if (isset($_POST['seach_btn'])) {
    $tukhoa = mysqli_real_escape_string($mysqli, $_POST['seach_product']);
} elseif (isset($_GET['seach_product'])) {
    // Nếu đi từ gợi ý (AJAX click link)
    $tukhoa = mysqli_real_escape_string($mysqli, $_GET['seach_product']);
}

// Nếu không có từ khóa -> quay về trang chủ bằng JavaScript (tránh lỗi header already sent)
if (empty($tukhoa)) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

// Lấy dữ liệu sản phẩm theo từ khóa
$sql_seach_product = mysqli_query($mysqli, "SELECT * FROM product 
    WHERE product_name LIKE '%$tukhoa%'
    ORDER BY product_id ASC");

$title = $tukhoa;
$count_seach = mysqli_num_rows($sql_seach_product);
?>

<!-- top Products -->
<div class="ads-grid py-sm-5 py-4">
    <?php if ($count_seach >= 1): ?>
        <div class="container py-xl-4 py-lg-2">
            <!-- tittle heading -->
            <h5 class="tittle-w3l text-center text-dark mb-lg-5 mb-sm-4 mb-3">
                Kết quả tìm kiếm phòng: <?php echo htmlspecialchars($title); ?>
            </h5>
            <!-- //tittle heading -->
            <div class="row">
                <!-- product left -->
                <div class="agileinfo-ads-display col-lg-9">
                    <div class="wrapper">
                        <!-- first section -->
                        <div class="product-sec1 px-sm-4 px-3 py-sm-5 py-3 mb-4">
                            <div class="row">
                                <?php while ($row_product = mysqli_fetch_array($sql_seach_product)): ?>
                                    <?php
                                    // Kiểm tra trạng thái phòng trong bảng donmuon
                                    $check_order = mysqli_query($mysqli, "SELECT trangThai FROM donmuon 
                                        WHERE product_id = '" . $row_product['product_id'] . "' 
                                        ORDER BY order_id DESC LIMIT 1");
                                    $room_status = "Trống";
                                    if ($check_order && mysqli_num_rows($check_order) > 0) {
                                        $row_order = mysqli_fetch_assoc($check_order);
                                        $room_status = $row_order['trangThai'];
                                    }

                                    $isBooked = ($room_status === 'Đã đặt');
                                    ?>
                                    <div class="col-md-4 product-men mt-5">
                                        <div class="men-pro-item simpleCart_shelfItem">
                                            <div class="men-thumb-item text-center">
                                                <img src="images/<?php echo $row_product['product_image']; ?>" 
                                                     alt="" 
                                                     class="img-fluid <?php echo $isBooked ? 'opacity-50' : ''; ?>">
                                                <div class="men-cart-pro">
                                                    <div class="inner-men-cart-pro">
                                                        <?php if (!$isBooked): ?>
                                                            <a href="?quanli=chitietsp&id=<?php echo $row_product['product_id']; ?>" class="link-product-add-cart">Xem chi tiết</a>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item-info-product text-center border-top mt-4">
                                                <h4 class="pt-1">
                                                    <a href="?quanli=chitietsp&id=<?php echo $row_product['product_id']; ?>">
                                                        <?php echo $row_product['product_name']; ?>
                                                    </a>
                                                </h4>
                                                <div class="info-product-details my-2">
                                                    <span style="color: red;">Giá: <?php echo number_format($row_product['price'], 0, ',', '.'); ?> VNĐ</span><br>
                                                    <span style="color: #333;">Loại phòng: <?php echo $row_product['room_type']; ?></span><br>
                                                    <span style="color: <?php echo $isBooked ? 'red' : 'green'; ?>;">
                                                        Trạng thái: <?php echo $isBooked ? 'Đã đặt' : 'Còn trống'; ?>
                                                    </span>
                                                </div>
                                                <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                                                    <form action="?quanli=giohang" method="post">
                                                        <fieldset>
                                                            <input type="hidden" name="tensanpham" value="<?php echo $row_product['product_name']; ?>" />
                                                            <input type="hidden" name="sanpham_id" value="<?php echo $row_product['product_id']; ?>" />
                                                            <input type="hidden" name="hinhanh" value="<?php echo $row_product['product_image']; ?>" />
                                                            <input type="hidden" name="soluong" value="1" />
                                                            <input type="submit" name="themgiohang" value="Đặt phòng" class="button" <?php echo $isBooked ? 'disabled' : ''; ?> />
                                                        </fieldset>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>
                        <!-- //first section -->
                    </div>
                </div>
                <!-- //product left -->

                <!-- product right -->
                <div class="col-lg-3 mt-lg-0 mt-4 p-lg-0">
                    <div class="side-bar p-sm-4 p-3">
                        <div class="search-hotel border-bottom py-2">
                            <h3 class="agileits-sear-head mb-3">Tìm kiếm phòng</h3>
                            <form action="index.php?quanli=timkiem" method="post">
                                <input type="search" placeholder="Nhập từ khóa" name="seach_product" required="" />
                                <input type="submit" name="seach_btn" value="Tìm kiếm" />
                            </form>
                        </div>
                    </div>
                </div>
                <!-- //product right -->
            </div>
        </div>
    <?php else: ?>
        <h5 class="text-center text-dark">
            Không tìm thấy phòng : <?php echo htmlspecialchars($title); ?> <br> <br>
            <a href="index.php" class="text-primary small">Trở lại trang chủ</a>
        </h5>
    <?php endif; ?>
</div>
<!-- //top products -->
