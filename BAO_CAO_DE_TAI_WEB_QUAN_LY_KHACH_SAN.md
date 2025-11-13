# BÁO CÁO ĐỀ TÀI: HỆ THỐNG QUẢN LÝ KHÁCH SẠN

## I. MỞ ĐẦU

### 1. Cơ sở khoa học và tính thực tiễn của đề tài

#### Tính thực tiễn của đề tài

Trong bối cảnh phát triển của ngành du lịch và dịch vụ khách sạn tại Việt Nam, việc quản lý khách sạn một cách hiệu quả và chuyên nghiệp trở nên vô cùng quan trọng. Hệ thống quản lý khách sạn trực tuyến giúp:

- **Tối ưu hóa quy trình đặt phòng**: Khách hàng có thể dễ dàng xem thông tin phòng, đặt phòng trực tuyến mà không cần đến tận nơi, tiết kiệm thời gian và công sức.

- **Quản lý hiệu quả**: Nhân viên và quản lý khách sạn có thể theo dõi tình trạng phòng, đơn đặt phòng, khách hàng một cách nhanh chóng và chính xác.

- **Tăng doanh thu**: Hệ thống giúp quản lý đơn đặt phòng tốt hơn, giảm thiểu tình trạng đặt trùng phòng, tối ưu hóa việc sử dụng phòng.

- **Cải thiện trải nghiệm khách hàng**: Khách hàng có thể tự do tìm kiếm, xem chi tiết phòng, đặt phòng và theo dõi đơn đặt của mình một cách thuận tiện.

#### Cơ sở khoa học của đề tài

Đề tài được xây dựng dựa trên các nguyên lý và công nghệ:

- **Kiến trúc Client-Server**: Hệ thống sử dụng mô hình web-based với PHP xử lý phía server và HTML/CSS/JavaScript xử lý phía client.

- **Cơ sở dữ liệu quan hệ**: Sử dụng hệ quản trị cơ sở dữ liệu MySQL để lưu trữ và quản lý dữ liệu một cách có cấu trúc.

- **Phương pháp lập trình hướng đối tượng**: Sử dụng các lớp và đối tượng trong PHP để tổ chức code một cách có hệ thống.

- **Bảo mật thông tin**: Áp dụng các biện pháp bảo mật như mã hóa mật khẩu (MD5), kiểm tra session, phân quyền người dùng.

### 2. Mục đích nghiên cứu

Mục đích nghiên cứu của đề tài là:

- **Tìm hiểu ngôn ngữ lập trình PHP**: Nghiên cứu và áp dụng PHP để xây dựng hệ thống web động, xử lý các yêu cầu từ phía client, tương tác với cơ sở dữ liệu.

- **Tìm hiểu hệ quản trị cơ sở dữ liệu MySQL**: Nghiên cứu cách thiết kế cơ sở dữ liệu, tạo bảng, thiết lập quan hệ giữa các bảng, thực hiện các truy vấn SQL.

- **Tìm hiểu các công nghệ web**: HTML5, CSS3, JavaScript, jQuery, Bootstrap để xây dựng giao diện người dùng đẹp mắt, thân thiện và responsive.

- **Nghiên cứu nghiệp vụ quản lý khách sạn**: Tìm hiểu các quy trình quản lý phòng, đặt phòng, quản lý khách hàng, quản lý đơn đặt phòng trong ngành khách sạn.

- **Xây dựng hệ thống quản lý khách sạn hoàn chỉnh**: Phát triển một hệ thống web đầy đủ các chức năng từ đăng ký, đăng nhập, xem phòng, đặt phòng, đến quản lý đơn đặt, quản lý khách hàng.

### 3. Đối tượng và phạm vi nghiên cứu

#### Các ngôn ngữ lập trình và công cụ

- **PHP (Hypertext Preprocessor)**: Ngôn ngữ lập trình phía server, xử lý logic nghiệp vụ, tương tác với cơ sở dữ liệu.

- **MySQL**: Hệ quản trị cơ sở dữ liệu quan hệ, lưu trữ và quản lý dữ liệu của hệ thống.

- **HTML5**: Ngôn ngữ đánh dấu siêu văn bản, xây dựng cấu trúc trang web.

- **CSS3**: Ngôn ngữ định kiểu, tạo giao diện đẹp mắt cho trang web.

- **JavaScript/jQuery**: Ngôn ngữ lập trình phía client, xử lý tương tác người dùng, tạo hiệu ứng động.

- **Bootstrap**: Framework CSS, tạo giao diện responsive và đẹp mắt.

- **XAMPP/WAMP**: Công cụ môi trường phát triển web server (Apache, MySQL, PHP).

- **Visual Studio Code/PhpStorm**: Công cụ soạn thảo code.

- **phpMyAdmin**: Công cụ quản lý cơ sở dữ liệu MySQL qua giao diện web.

#### Các kỹ năng cơ bản về nghiệp vụ

- **Quản lý phòng**: Thêm, sửa, xóa thông tin phòng, phân loại phòng theo danh mục, quản lý trạng thái phòng (trống, đã đặt, đang dọn).

- **Quản lý đặt phòng**: Xử lý đơn đặt phòng, cập nhật trạng thái đơn đặt, quản lý ngày check-in và check-out.

- **Quản lý khách hàng**: Lưu trữ thông tin khách hàng, theo dõi lịch sử đặt phòng, quản lý tài khoản khách hàng.

- **Quản lý danh mục**: Phân loại phòng theo các danh mục khác nhau (ví dụ: phòng đơn, phòng đôi, phòng suite).

- **Quản lý tài khoản**: Quản lý tài khoản admin, nhân viên và khách hàng với các quyền truy cập khác nhau.

#### Loại phần mềm cần phát triển

- **Hệ thống quản lý khách sạn web-based**: Phần mềm quản lý khách sạn chạy trên nền tảng web, có thể truy cập qua trình duyệt web.

- **Hệ thống đa người dùng**: Hỗ trợ nhiều loại người dùng với các quyền khác nhau (Admin, Nhân viên, Khách hàng).

- **Hệ thống có giao diện người dùng thân thiện**: Giao diện đẹp mắt, dễ sử dụng, responsive trên các thiết bị khác nhau.

### 4. Phương pháp nghiên cứu

#### Các phương pháp nghiên cứu lý thuyết áp dụng

- **Nghiên cứu tài liệu**: Tìm hiểu các tài liệu về lập trình web với PHP, MySQL, HTML/CSS/JavaScript.

- **Nghiên cứu các hệ thống tương tự**: Tham khảo các hệ thống quản lý khách sạn hiện có để hiểu rõ yêu cầu và chức năng cần thiết.

- **Phân tích và thiết kế hệ thống**: Phân tích yêu cầu, thiết kế cơ sở dữ liệu, thiết kế giao diện người dùng.

- **Nghiên cứu các phương pháp bảo mật**: Tìm hiểu các biện pháp bảo mật trong ứng dụng web như mã hóa mật khẩu, kiểm tra session, bảo vệ chống SQL injection.

#### Các phương pháp thực nghiệm áp dụng

- **Lập trình và phát triển**: Sử dụng PHP, MySQL, HTML/CSS/JavaScript để xây dựng hệ thống.

- **Kiểm thử chức năng**: Kiểm tra các chức năng của hệ thống như đăng ký, đăng nhập, đặt phòng, quản lý đơn đặt.

- **Kiểm thử giao diện**: Kiểm tra giao diện trên các trình duyệt khác nhau, trên các thiết bị khác nhau.

- **Tối ưu hóa**: Tối ưu hóa code, cơ sở dữ liệu để hệ thống hoạt động nhanh và hiệu quả.

- **Sửa lỗi và cải tiến**: Phát hiện và sửa các lỗi, cải tiến các chức năng để hệ thống hoạt động tốt hơn.

### 5. Thời gian thực hiện

Từ tháng [X] năm [YYYY] đến tháng [Y] năm [YYYY]

### 6. Kết quả dự kiến đạt được

- **Thiết kế được hệ thống quản lý khách sạn web-based**: Hệ thống có đầy đủ các chức năng quản lý phòng, đặt phòng, quản lý khách hàng, quản lý đơn đặt phòng.

- **Xây dựng được cơ sở dữ liệu**: Thiết kế và xây dựng cơ sở dữ liệu MySQL với các bảng và quan hệ phù hợp.

- **Xây dựng được giao diện người dùng**: Giao diện đẹp mắt, thân thiện, dễ sử dụng, responsive trên các thiết bị khác nhau.

- **Viết được khóa luận theo yêu cầu**: Viết khóa luận theo yêu cầu của Khoa Công nghệ thông tin, Trường Đại Học Tài nguyên Và Môi trường TP. Hồ Chí Minh.

---

## II. NỘI DUNG

### LỜI MỞ ĐẦU

Trong thời đại công nghệ số hiện nay, việc ứng dụng công nghệ thông tin vào quản lý khách sạn đã trở thành xu hướng tất yếu. Hệ thống quản lý khách sạn trực tuyến không chỉ giúp khách hàng dễ dàng đặt phòng mà còn giúp nhà quản lý khách sạn quản lý hiệu quả hơn.

Khóa luận này trình bày việc nghiên cứu, phân tích, thiết kế và xây dựng hệ thống quản lý khách sạn web-based sử dụng công nghệ PHP và MySQL. Hệ thống cung cấp các chức năng cơ bản như quản lý phòng, đặt phòng, quản lý khách hàng, quản lý đơn đặt phòng.

### Chương 1. TỔNG QUAN TÀI LIỆU

#### 1.1. Giới thiệu về hệ thống quản lý khách sạn

Hệ thống quản lý khách sạn là một phần mềm ứng dụng được sử dụng để quản lý các hoạt động hàng ngày của khách sạn như đặt phòng, quản lý phòng, quản lý khách hàng, thanh toán, v.v. Hệ thống này giúp nhà quản lý khách sạn:

- Theo dõi tình trạng phòng (trống, đã đặt, đang dọn)
- Quản lý đơn đặt phòng
- Quản lý thông tin khách hàng
- Tính toán doanh thu
- Báo cáo thống kê

#### 1.2. Công nghệ sử dụng

##### 1.2.1. PHP (Hypertext Preprocessor)

PHP là ngôn ngữ lập trình kịch bản phía server, được sử dụng rộng rãi để phát triển ứng dụng web. PHP có các ưu điểm:

- Dễ học và sử dụng
- Hỗ trợ nhiều cơ sở dữ liệu
- Cộng đồng phát triển lớn
- Miễn phí và mã nguồn mở

##### 1.2.2. MySQL

MySQL là hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) mã nguồn mở, được sử dụng phổ biến trong các ứng dụng web. MySQL có các ưu điểm:

- Hiệu suất cao
- Dễ sử dụng
- Miễn phí
- Hỗ trợ nhiều nền tảng

##### 1.2.3. HTML/CSS/JavaScript

- **HTML5**: Ngôn ngữ đánh dấu siêu văn bản, xây dựng cấu trúc trang web
- **CSS3**: Ngôn ngữ định kiểu, tạo giao diện đẹp mắt
- **JavaScript/jQuery**: Ngôn ngữ lập trình phía client, xử lý tương tác người dùng

##### 1.2.4. Bootstrap

Bootstrap là framework CSS front-end mã nguồn mở, giúp tạo giao diện responsive và đẹp mắt một cách nhanh chóng.

#### 1.3. Phân tích yêu cầu hệ thống

##### 1.3.1. Yêu cầu chức năng

**Đối với khách hàng:**
- Đăng ký và đăng nhập tài khoản
- Xem danh sách phòng
- Tìm kiếm phòng
- Xem chi tiết phòng
- Đặt phòng
- Xem đơn đặt phòng của mình
- Cập nhật thông tin cá nhân
- Đổi mật khẩu
- Quên mật khẩu

**Đối với Admin/Nhân viên:**
- Đăng nhập vào hệ thống quản trị
- Quản lý phòng (thêm, sửa, xóa)
- Quản lý danh mục phòng (thêm, sửa, xóa)
- Quản lý đơn đặt phòng (xem, cập nhật trạng thái)
- Quản lý khách hàng (xem thông tin, xem lịch sử đặt phòng)
- Quản lý tài khoản (admin, nhân viên, khách hàng)
- Xem thống kê và báo cáo

##### 1.3.2. Yêu cầu phi chức năng

- **Bảo mật**: Mã hóa mật khẩu, kiểm tra session, phân quyền người dùng
- **Hiệu suất**: Hệ thống phải hoạt động nhanh, phản hồi nhanh
- **Giao diện**: Đẹp mắt, thân thiện, dễ sử dụng, responsive
- **Khả năng mở rộng**: Dễ dàng mở rộng và bảo trì

#### 1.4. Thiết kế cơ sở dữ liệu

##### 1.4.1. Các bảng trong cơ sở dữ liệu

**Bảng quanly_taikhoan** (Quản lý tài khoản Admin/Nhân viên):
- user_id (PK)
- user_name
- user_email
- user_password
- user_phone
- user_address
- user_code
- role (1: Admin, 2: Nhân viên)

**Bảng quanli_user** (Quản lý tài khoản khách hàng):
- user_id (PK)
- user_name
- user_email
- user_password
- user_phone
- user_address
- user_code
- role (0: Khách hàng)

**Bảng tbl_category** (Danh mục phòng):
- category_id (PK)
- category_name

**Bảng product** (Phòng):
- product_id (PK)
- product_name
- product_image
- product_details
- category_id (FK)
- price
- room_type

**Bảng customer** (Khách hàng):
- customer_id (PK)
- customer_name
- customer_phone
- customer_email
- customer_address
- customer_note
- user_code

**Bảng cart** (Giỏ hàng):
- cart_id (PK)
- product_id (FK)
- product_name
- product_image
- product_quantity

**Bảng donmuon** (Đơn đặt phòng):
- order_id (PK)
- product_id (FK)
- customer_id (FK)
- mahang
- soluong
- ngay_muon (ngày check-in)
- ngay_tra (ngày check-out)
- trangThai (Còn trống, Đã đặt, Đang dọn)

**Bảng giaodich** (Giao dịch):
- transaction_id (PK)
- khachhang_id (FK)
- sanpham_id (FK)
- soluong
- magiaodich
- ngayThangNam

##### 1.4.2. Quan hệ giữa các bảng

- `product.category_id` → `tbl_category.category_id`
- `donmuon.product_id` → `product.product_id`
- `donmuon.customer_id` → `customer.customer_id`
- `cart.product_id` → `product.product_id`
- `giaodich.khachhang_id` → `customer.customer_id`
- `giaodich.sanpham_id` → `product.product_id`

### Chương 2. PHƯƠNG PHÁP THỰC HIỆN

#### 2.1. Kiến trúc hệ thống

Hệ thống được xây dựng theo kiến trúc 3 lớp:

- **Lớp trình bày (Presentation Layer)**: Giao diện người dùng (HTML/CSS/JavaScript)
- **Lớp xử lý nghiệp vụ (Business Logic Layer)**: Xử lý logic nghiệp vụ (PHP)
- **Lớp dữ liệu (Data Layer)**: Cơ sở dữ liệu (MySQL)

#### 2.2. Cấu trúc thư mục dự án

```
ASM_PHP1/
├── admin/              # Thư mục quản trị
│   ├── common/         # Các file chung (header, footer, sidebar, checkLogin)
│   ├── handle_admin/   # Xử lý các chức năng admin
│   ├── index.php       # Trang dashboard admin
│   ├── loginadmin.php  # Trang đăng nhập admin
│   ├── donhang.php     # Quản lý đơn đặt phòng
│   ├── xulysanpham.php # Quản lý phòng
│   ├── xulydanhmuc.php # Quản lý danh mục
│   ├── customer.php    # Quản lý khách hàng
│   └── ...
├── frontend/           # Thư mục giao diện người dùng
│   ├── handleuser/     # Xử lý các chức năng user
│   ├── home.php        # Trang chủ
│   ├── chitietsp.php   # Chi tiết phòng
│   ├── cart.php        # Giỏ hàng
│   ├── thanhtoan.php   # Thanh toán
│   ├── dondamua.php    # Đơn đã đặt
│   └── ...
├── db/                 # Thư mục cơ sở dữ liệu
│   └── connect.php     # File kết nối database
├── css/                # Thư mục CSS
├── js/                 # Thư mục JavaScript
├── images/             # Thư mục hình ảnh
└── index.php           # File index chính
```

#### 2.3. Các chức năng chính

##### 2.3.1. Chức năng đăng ký và đăng nhập

**Đăng ký khách hàng:**
- Người dùng nhập thông tin: tên, email, mật khẩu, số điện thoại, địa chỉ
- Hệ thống kiểm tra email đã tồn tại chưa
- Mã hóa mật khẩu bằng MD5
- Lưu thông tin vào bảng `quanli_user`

**Đăng nhập:**
- Người dùng nhập email và mật khẩu
- Hệ thống kiểm tra thông tin trong database
- Tạo session để lưu trữ thông tin người dùng
- Phân quyền truy cập dựa trên role

##### 2.3.2. Chức năng xem và tìm kiếm phòng

**Xem danh sách phòng:**
- Hiển thị danh sách phòng theo danh mục
- Hiển thị thông tin: tên phòng, hình ảnh, giá, loại phòng, trạng thái
- Phân trang kết quả

**Tìm kiếm phòng:**
- Người dùng nhập từ khóa tìm kiếm
- Hệ thống tìm kiếm trong tên phòng
- Hiển thị kết quả tìm kiếm

**Xem chi tiết phòng:**
- Hiển thị đầy đủ thông tin phòng: tên, hình ảnh, mô tả, giá, loại phòng, trạng thái
- Cho phép thêm vào giỏ hàng hoặc đặt phòng ngay

##### 2.3.3. Chức năng đặt phòng

**Thêm vào giỏ hàng:**
- Người dùng chọn phòng và thêm vào giỏ hàng
- Lưu thông tin vào bảng `cart`
- Kiểm tra phòng đã được đặt chưa

**Thanh toán:**
- Người dùng nhập thông tin: ngày check-in, ngày check-out, ghi chú
- Hệ thống kiểm tra ngày hợp lệ
- Tạo đơn đặt phòng trong bảng `donmuon`
- Tạo thông tin khách hàng trong bảng `customer`
- Tạo giao dịch trong bảng `giaodich`
- Xóa sản phẩm khỏi giỏ hàng
- Cập nhật trạng thái phòng

##### 2.3.4. Chức năng quản lý đơn đặt phòng (Admin)

**Xem danh sách đơn đặt phòng:**
- Hiển thị danh sách đơn đặt phòng
- Hiển thị thông tin: mã đơn, tên khách hàng, ngày đặt, ngày trả, trạng thái
- Phân trang kết quả

**Cập nhật trạng thái đơn đặt:**
- Admin có thể cập nhật trạng thái: Còn trống, Đã đặt, Đang dọn
- Tự động cập nhật trạng thái phòng khi đơn đặt được xác nhận hoặc hủy

**Xem chi tiết đơn đặt:**
- Hiển thị đầy đủ thông tin khách hàng
- Hiển thị danh sách phòng trong đơn đặt

##### 2.3.5. Chức năng quản lý phòng (Admin)

**Thêm phòng:**
- Admin nhập thông tin: tên phòng, hình ảnh, danh mục, giá, loại phòng
- Kiểm tra định dạng và kích thước hình ảnh
- Upload hình ảnh lên server
- Lưu thông tin vào bảng `product`

**Sửa phòng:**
- Admin chọn phòng cần sửa
- Cập nhật thông tin phòng
- Có thể cập nhật hình ảnh mới hoặc giữ hình ảnh cũ

**Xóa phòng:**
- Admin chọn phòng cần xóa
- Xác nhận trước khi xóa
- Xóa thông tin trong bảng `product`

##### 2.3.6. Chức năng quản lý danh mục (Admin)

**Thêm danh mục:**
- Admin nhập tên danh mục
- Lưu vào bảng `tbl_category`

**Sửa danh mục:**
- Admin chọn danh mục cần sửa
- Cập nhật tên danh mục

**Xóa danh mục:**
- Admin chọn danh mục cần xóa
- Xác nhận trước khi xóa

##### 2.3.7. Chức năng quản lý khách hàng (Admin)

**Xem danh sách khách hàng:**
- Hiển thị danh sách khách hàng đã đặt phòng
- Hiển thị thông tin: tên, số điện thoại, địa chỉ, email
- Phân trang kết quả

**Xem lịch sử đặt phòng:**
- Admin chọn khách hàng
- Hiển thị lịch sử đặt phòng của khách hàng đó

##### 2.3.8. Chức năng quản lý tài khoản (Admin)

**Quản lý tài khoản Admin/Nhân viên:**
- Xem danh sách tài khoản admin và nhân viên
- Thêm, sửa, xóa tài khoản
- Phân quyền: Admin (role=1), Nhân viên (role=2)

**Quản lý tài khoản khách hàng:**
- Xem danh sách tài khoản khách hàng
- Xem thông tin chi tiết khách hàng

#### 2.4. Bảo mật hệ thống

##### 2.4.1. Mã hóa mật khẩu

- Sử dụng hàm MD5 để mã hóa mật khẩu trước khi lưu vào database
- Mật khẩu không được lưu dạng plain text

##### 2.4.2. Kiểm tra session

- Sử dụng session để lưu trữ thông tin người dùng đã đăng nhập
- Kiểm tra session trước khi truy cập các trang quản trị
- Tự động chuyển hướng về trang đăng nhập nếu chưa đăng nhập

##### 2.4.3. Phân quyền người dùng

- Phân quyền dựa trên role: Admin (role=1), Nhân viên (role=2), Khách hàng (role=0)
- Chỉ Admin và Nhân viên mới có thể truy cập trang quản trị
- Khách hàng chỉ có thể truy cập các chức năng dành cho khách hàng

##### 2.4.4. Bảo vệ chống SQL Injection

- Sử dụng `mysqli_real_escape_string()` để escape các ký tự đặc biệt
- Sử dụng prepared statements khi có thể

#### 2.5. Giao diện người dùng

##### 2.5.1. Giao diện khách hàng

- **Trang chủ**: Hiển thị danh sách phòng theo danh mục, slider hình ảnh
- **Trang danh mục**: Hiển thị phòng theo danh mục
- **Trang chi tiết phòng**: Hiển thị thông tin chi tiết phòng, nút đặt phòng
- **Trang giỏ hàng**: Hiển thị các phòng đã chọn
- **Trang thanh toán**: Form nhập thông tin đặt phòng
- **Trang đơn đã đặt**: Hiển thị danh sách đơn đặt phòng của khách hàng
- **Trang thông tin cá nhân**: Hiển thị và cập nhật thông tin cá nhân

##### 2.5.2. Giao diện quản trị

- **Trang dashboard**: Hiển thị thống kê tổng quan (số đơn đặt, số khách hàng, đơn chờ xử lý)
- **Trang quản lý phòng**: Danh sách phòng, form thêm/sửa phòng
- **Trang quản lý đơn đặt**: Danh sách đơn đặt, cập nhật trạng thái
- **Trang quản lý khách hàng**: Danh sách khách hàng, xem lịch sử đặt phòng
- **Trang quản lý danh mục**: Danh sách danh mục, form thêm/sửa danh mục
- **Trang quản lý tài khoản**: Danh sách tài khoản, form thêm/sửa tài khoản

### Chương 3. CÀI ĐẶT THỰC NGHIỆM

#### 3.1. Môi trường phát triển

##### 3.1.1. Cài đặt XAMPP

- Tải và cài đặt XAMPP (Apache, MySQL, PHP)
- Khởi động Apache và MySQL
- Truy cập phpMyAdmin để quản lý database

##### 3.1.2. Cài đặt cơ sở dữ liệu

- Tạo database `webquanlykhachsan`
- Import file SQL hoặc tạo các bảng thủ công
- Thiết lập các quan hệ giữa các bảng

##### 3.1.3. Cấu hình dự án

- Đặt thư mục dự án vào `htdocs` của XAMPP
- Cấu hình file `connect.php` với thông tin database
- Cấu hình đường dẫn và URL

#### 3.2. Cài đặt và chạy hệ thống

##### 3.2.1. Các bước cài đặt

1. Copy thư mục dự án vào `C:\xampp\htdocs\`
2. Khởi động XAMPP (Apache và MySQL)
3. Tạo database `webquanlykhachsan` trong phpMyAdmin
4. Import file SQL hoặc tạo các bảng thủ công
5. Mở trình duyệt và truy cập `http://localhost/ASM_PHP1/`

##### 3.2.2. Tài khoản mặc định

- **Admin**: Tạo tài khoản admin đầu tiên thông qua trang đăng ký admin
- **Khách hàng**: Đăng ký tài khoản mới thông qua trang đăng ký

#### 3.3. Kiểm thử hệ thống

##### 3.3.1. Kiểm thử chức năng khách hàng

- Đăng ký tài khoản mới
- Đăng nhập
- Xem danh sách phòng
- Tìm kiếm phòng
- Xem chi tiết phòng
- Thêm phòng vào giỏ hàng
- Đặt phòng
- Xem đơn đã đặt
- Cập nhật thông tin cá nhân
- Đổi mật khẩu

##### 3.3.2. Kiểm thử chức năng quản trị

- Đăng nhập admin
- Quản lý phòng (thêm, sửa, xóa)
- Quản lý danh mục (thêm, sửa, xóa)
- Quản lý đơn đặt phòng (xem, cập nhật trạng thái)
- Quản lý khách hàng (xem thông tin, xem lịch sử)
- Quản lý tài khoản
- Xem thống kê và báo cáo

##### 3.3.3. Kiểm thử bảo mật

- Kiểm tra mã hóa mật khẩu
- Kiểm tra session
- Kiểm tra phân quyền
- Kiểm tra bảo vệ chống SQL injection

#### 3.4. Kết quả thực nghiệm

Hệ thống đã được xây dựng và kiểm thử thành công với các chức năng:

- ✅ Đăng ký và đăng nhập
- ✅ Xem và tìm kiếm phòng
- ✅ Đặt phòng
- ✅ Quản lý đơn đặt phòng
- ✅ Quản lý phòng
- ✅ Quản lý danh mục
- ✅ Quản lý khách hàng
- ✅ Quản lý tài khoản
- ✅ Thống kê và báo cáo

Hệ thống hoạt động ổn định, giao diện đẹp mắt, thân thiện với người dùng.

### KẾT LUẬN

Qua quá trình nghiên cứu, phân tích, thiết kế và xây dựng hệ thống quản lý khách sạn, em đã đạt được những kết quả sau:

#### Những đóng góp chính

1. **Xây dựng thành công hệ thống quản lý khách sạn web-based**: Hệ thống có đầy đủ các chức năng cơ bản để quản lý khách sạn như quản lý phòng, đặt phòng, quản lý khách hàng, quản lý đơn đặt phòng.

2. **Thiết kế và xây dựng cơ sở dữ liệu**: Đã thiết kế cơ sở dữ liệu với 8 bảng chính và các quan hệ giữa chúng, đảm bảo tính nhất quán và toàn vẹn dữ liệu.

3. **Xây dựng giao diện người dùng**: Giao diện đẹp mắt, thân thiện, dễ sử dụng, responsive trên các thiết bị khác nhau.

4. **Áp dụng các biện pháp bảo mật**: Đã áp dụng các biện pháp bảo mật như mã hóa mật khẩu, kiểm tra session, phân quyền người dùng, bảo vệ chống SQL injection.

#### Hạn chế và hướng phát triển

**Hạn chế:**
- Chưa có chức năng thanh toán trực tuyến
- Chưa có chức năng gửi email xác nhận
- Chưa có chức năng đánh giá phòng
- Chưa có chức năng báo cáo chi tiết

**Hướng phát triển:**
- Tích hợp thanh toán trực tuyến (PayPal, Stripe, v.v.)
- Tích hợp gửi email xác nhận đặt phòng
- Thêm chức năng đánh giá và bình luận phòng
- Phát triển ứng dụng mobile
- Thêm chức năng báo cáo chi tiết và biểu đồ thống kê
- Tối ưu hóa hiệu suất và bảo mật

#### Kinh nghiệm thu được

Qua quá trình thực hiện đề tài, em đã:

- Nâng cao kiến thức về lập trình web với PHP và MySQL
- Học được cách thiết kế và xây dựng cơ sở dữ liệu
- Học được cách xây dựng giao diện web đẹp mắt với HTML/CSS/JavaScript và Bootstrap
- Học được cách áp dụng các biện pháp bảo mật trong ứng dụng web
- Rèn luyện kỹ năng phân tích, thiết kế và phát triển phần mềm

---

## III. DỰ KIẾN KẾ HOẠCH THỰC HIỆN

| Thời gian | Nội dung | Địa điểm thực hiện |
|-----------|----------|-------------------|
| Tuần 1 | Nghiên cứu tài liệu, phân tích yêu cầu, thiết kế hệ thống | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 2 | Thiết kế cơ sở dữ liệu, tạo các bảng và quan hệ | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 3 | Xây dựng giao diện người dùng (HTML/CSS), trang chủ, trang danh mục | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 4 | Phát triển chức năng đăng ký, đăng nhập, xem phòng, tìm kiếm | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 5 | Phát triển chức năng đặt phòng, giỏ hàng, thanh toán | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 6 | Phát triển giao diện và chức năng quản trị: quản lý phòng, danh mục | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 7 | Phát triển chức năng quản lý đơn đặt phòng, quản lý khách hàng, quản lý tài khoản | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 8 | Kiểm thử hệ thống, sửa lỗi, tối ưu hóa | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 9 | Viết khóa luận, chuẩn bị báo cáo | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |
| Tuần 10 | Hoàn thiện khóa luận, chuẩn bị bảo vệ | Trường ĐH Tài Nguyên Và Môi Trường TP Hồ Chí Minh |

---

## IV. TÀI LIỆU THAM KHẢO

1. PHP Manual. (2024). *PHP: Hypertext Preprocessor*. Truy cập từ: https://www.php.net/manual/

2. MySQL Documentation. (2024). *MySQL Reference Manual*. Truy cập từ: https://dev.mysql.com/doc/

3. W3Schools. (2024). *HTML, CSS, JavaScript Tutorials*. Truy cập từ: https://www.w3schools.com/

4. Bootstrap Documentation. (2024). *Bootstrap - The most popular HTML, CSS, and JS library*. Truy cập từ: https://getbootstrap.com/docs/

5. jQuery Documentation. (2024). *jQuery API Documentation*. Truy cập từ: https://api.jquery.com/

6. PHP The Right Way. (2024). *PHP: The Right Way*. Truy cập từ: https://phptherightway.com/

7. MySQLi Extension. (2024). *PHP MySQLi Extension*. Truy cập từ: https://www.php.net/manual/en/book.mysqli.php

8. MDN Web Docs. (2024). *Web technologies for developers*. Truy cập từ: https://developer.mozilla.org/

9. Stack Overflow. (2024). *Stack Overflow - Where Developers Learn, Share, & Build Careers*. Truy cập từ: https://stackoverflow.com/

10. GitHub. (2024). *GitHub - Where software is built*. Truy cập từ: https://github.com/

---

## V. CÁC CƠ QUAN, ĐƠN VỊ CẦN LIÊN HỆ

Khoa Công nghệ Thông tin – Trường Đại Học Tài Nguyên Và Môi Trường TP Hồ Chí Minh, 236B Lê Văn Sỹ, Phường Tân Sơn Hòa, TP. Hồ Chí Minh.

