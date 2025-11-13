<?php
include('../db/connect.php');
session_start();
include('./common/checkLogin.php');
?>

<?php
if (isset($_POST['themsanpham'])) {
    $tensanpham = mysqli_real_escape_string($mysqli, $_POST['tensanpham']);
    $hinhanh = $_FILES['hinhanh']['name'];
    $hinhanh_tmp = $_FILES['hinhanh']['tmp_name'];
    $danhmuc = $_POST['danhmuc'];
    $price = $_POST['price']; // Mức giá
    $room_type = $_POST['room_type']; // Loại phòng
    $path = '../images/';

    // Validate image
    $allowedFormats = array('jpg', 'jpeg', 'png', 'gif', 'webp');
    $fileExt = strtolower(pathinfo($hinhanh, PATHINFO_EXTENSION));
    if (!in_array($fileExt, $allowedFormats)) {
        echo "<script> alert('Chỉ cho phép tải lên các định dạng JPG, JPEG, PNG, GIF, WEBP.') </script>";
    } else {
        $allowedSize = 2 * 1024 * 1024; // 2 MB
        $fileSize = $_FILES['hinhanh']['size'];
        if ($fileSize > $allowedSize) {
            echo "<script> alert('Kích thước ảnh quá lớn. Vui lòng tải lên ảnh < 2MB.') </script>";
        } else {
            // Insert phòng vào DB
            $sql_insert = "INSERT INTO product(product_name, product_image, category_id, price, room_type) 
                           VALUES('$tensanpham', '$hinhanh', '$danhmuc', '$price', '$room_type')";
            if (mysqli_query($mysqli, $sql_insert)) {
                move_uploaded_file($hinhanh_tmp, $path . $hinhanh);
                echo "<script> alert('Đã thêm phòng: $tensanpham') </script>";
                header('Location: xulysanpham.php');
                exit();
            } else {
                echo "<script> alert('Có lỗi khi thêm phòng!') </script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('./common/head.php'); ?>
<body id="page-top">
<div id="wrapper">
    <?php include('./common/sidebar.php'); ?>
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <?php include('./common/topbar.php'); ?>

            <div class="container-fluid">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <a href="index.php">Dashboard</a> <span class="text-dark"> / </span>
                            <a href="xulysanpham.php">Quản lí phòng</a>
                            <span class="text-dark">  / Thêm phòng</span>
                        </h6>
                    </div>
                </div>

                <div class="col-lg-10 col-lg-12 mb-5">
                    <h4 class="py-1 text-center">Thêm phòng</h4>
                    <form class="row" action="" method="post" enctype="multipart/form-data">
                        <div class="col-1"></div>
                        <div class="col-lg-5">
                            <label>Tên phòng</label>
                            <input type="text" class="form-control" name="tensanpham" placeholder="Tên phòng" required>

                            <label>Hình ảnh</label>
                            <input type="file" class="form-control" name="hinhanh" required>

                            <?php $sql_danhmuc = mysqli_query($mysqli, "SELECT * FROM tbl_category ORDER BY category_id ASC"); ?>
                            <label>Danh mục phòng</label>
                            <select class="form-control" name="danhmuc" required>
                                <option value="">Chọn danh mục</option>
                                <?php while ($row_danhmuc = mysqli_fetch_array($sql_danhmuc)) { ?>
                                    <option value="<?php echo $row_danhmuc['category_id'] ?>"><?php echo $row_danhmuc['category_name'] ?></option>
                                <?php } ?>
                            </select>

                            <label>Mức giá (VNĐ)</label>
                            <input type="number" class="form-control" name="price" placeholder="Nhập mức giá" required>

                            <label>Loại phòng</label>
                            <select class="form-control" name="room_type" required>
                                <option value="Phòng thường">Phòng thường</option>
                                <option value="Phòng cao cấp">Phòng cao cấp</option>
                            </select>

                            <input type="submit" name="themsanpham" value="Thêm phòng" class="btn btn-success my-2" style="width: 200px;">
                        </div>
                        <div class="col-6"></div>
                        <div class="col-1"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
<?php include('./common/modal.php'); ?>
</body>
</html>
