<!-- top Products -->
<div class="ads-grid py-sm-5 py-4">
    <div class="container py-xl-4 py-lg-2">
        
        <div class="row">
            <!-- product left -->
            <div class="agileinfo-ads-display col-lg-9">
                <div class="wrapper">
                    <?php
                    $sql_cate_home = mysqli_query($mysqli, "SELECT * FROM tbl_category ORDER BY category_id ASC");
                    while ($row_cate_home = mysqli_fetch_array($sql_cate_home)) {
                        $id_category = $row_cate_home['category_id'];
                    ?>
                        <div class="product-sec1 px-sm-4 px-3 py-sm-5 py-3 mb-4">
                            <h3 class="heading-tittle text-center"><?php echo $row_cate_home['category_name'] ?></h3>
                            <div class="row">   
                                <?php
                                $sql_product = mysqli_query($mysqli, "SELECT * FROM product WHERE category_id='$id_category' ORDER BY product_id DESC");
                                while ($row_product = mysqli_fetch_array($sql_product)) {

                                    $product_id = $row_product['product_id'];
                                    $sql_status = mysqli_query($mysqli, "SELECT trangThai FROM donmuon WHERE product_id = '$product_id' ORDER BY order_id DESC LIMIT 1");
                                    $row_status = mysqli_fetch_array($sql_status);
                                    $trangThai = isset($row_status['trangThai']) ? $row_status['trangThai'] : 'Còn trống';

                                    $isBooked = ($trangThai == 'Đã đặt');
                                ?>
                                    <div class="col-md-4 product-men mt-5">
                                        <div class="men-pro-item simpleCart_shelfItem">
                                            <div class="men-thumb-item text-center">
                                                <img src="images/<?php echo $row_product['product_image'] ?>" alt="" class="img-fluid product-img">
                                                <div class="men-cart-pro">
                                                    <div class="inner-men-cart-pro">
                                                        <a href="?quanli=chitietsp&id=<?php echo $row_product['product_id'] ?>&category=<?php echo $row_product['category_id'] ?>" class="link-product-add-cart">Xem phòng</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="item-info-product text-center border-top mt-4">
                                                <h4 class="pt-1">
                                                    <a href="?quanli=chitietsp&id=<?php echo $row_product['product_id'] ?>&category=<?php echo $row_product['category_id'] ?>">
                                                        <?php echo $row_product['product_name'] ?>
                                                    </a>
                                                </h4>
                                                <p>Loại phòng: <?php echo $row_product['room_type'] ?></p>
                                                <p>Giá: <?php echo number_format($row_product['price'],0,",",".") ?> VND</p>
                                                <p>Trạng thái: 
                                                    <span class="<?php echo $trangThai=='Còn trống'?'text-success':($trangThai=='Đã đặt'?'text-danger':'text-info'); ?>">
                                                        <?php echo $trangThai; ?>
                                                    </span>
                                                </p>
                                                <div class="snipcart-details top_brand_home_details item_add single-item hvr-outline-out">
                                                    <form action="?quanli=giohang" method="post" id="addToCartForm"
                                                        onsubmit="<?php if($isBooked) echo 'alert(\'Phòng này đã được đặt!\'); return false;'; ?>">
                                                        <fieldset>
                                                            <input type="hidden" name="tensanpham" value="<?php echo $row_product['product_name'] ?>" />
                                                            <input type="hidden" name="sanpham_id" value="<?php echo $row_product['product_id'] ?>" />
                                                            <input type="hidden" name="hinhanh" value="<?php echo $row_product['product_image'] ?>" />
                                                            <input type="hidden" name="soluong" value="1"/>
                                                            <input type="submit" name="themgiohang" value="Đặt phòng" class="button" 
                                                                <?php if($isBooked) echo 'disabled style="opacity:0.5;cursor:not-allowed;"'; ?> />
                                                        </fieldset>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <!-- //product left -->

            <!-- product right -->
            <div class="col-lg-3 mt-lg-0 mt-4 p-lg-0">
                <div class="side-bar p-sm-4 p-3">
                    <div class="customer-rev border-bottom left-side py-2">
                        <h3 class="agileits-sear-head mb-3">Đánh giá khách hàng</h3>
                        <ul>
                            <li>
                                <a href="#">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star-half"></i>
                                    <span>5.0</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="left-side border-bottom py-2">
                        <h3 class="agileits-sear-head mb-3">Danh mục sản phẩm</h3>
                        <ul>
                            <?php
                            $sql_category_sidebar = mysqli_query($mysqli, 'SELECT * FROM tbl_category ORDER BY category_id ASC');
                            while ($row_category_sidebar = mysqli_fetch_array($sql_category_sidebar)) {
                            ?>
                                <li>
                                    <input type="checkbox" class="checked">
                                    <span class="span"><a href="danhmucsp.php?id=<?php echo $row_category_sidebar['category_id'] ?>"><?php echo $row_category_sidebar['category_name'] ?></a></span>
                                </li>
                            <?php
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- //product right -->
        </div>
    </div>
</div>
<!-- //top products -->

<style>
    .product-img {
        width: 220px;
        height: 300px;
        object-fit: cover;
        display: block;
        margin: 0 auto;
    }
</style>
