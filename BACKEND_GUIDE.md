# 📜 DỰ ÁN QUẢN LÝ THƯ VIỆN - QUY ĐỊNH & PHÂN CHIA NHIỆM VỤ

    Mục tiêu: Xây dựng lại hệ thống đồng nhất, tránh xung đột code (conflict) khi merge 14 người và đảm bảo tiến độ dự án.

## 📂 1. CẤU TRÚC THƯ MỤC CHUẨN (TUYỆT ĐỐI TUÂN THỦ)

    Dự án được chia theo mô hình MVC rút gọn. Mỗi thành viên chỉ làm việc trong các file được chỉ định.
    code Text

    final-api/
    ├── app/
    │ ├── common/ (Dùng chung: db.php, define.php)
    │ ├── controller/ (Chứa cac file xử lý logic)
    │ └── model/ (Chứa 4 file SQL chính - Nhiều người dùng chung)
    ├── web/ (Chứa CSS, JS dùng chung và Ảnh Upload)
    final-frontend/ (Chứa 14 bộ giao diện HTML/JS tương ứng)

## 👥 2. PHÂN CHIA FILE CHI TIẾT (14 THÀNH VIÊN)

    STT	    Controller File	            Các chức năng (No)
    1	    AuthController.php	        No1 (Login), No2 (Reset Password)
    2	    BookController.php	        No3 (Search), No4 (Add), No5 (Edit)
    3	    UserController.php	        No6 (Search), No7 (Add), No8 (Edit)
    4	    BorrowController.php	    No11 (Mượn sách - Action chính)
    5	    LedgerController.php	    No9 (Basic), No10 (Adv), No12 (LS Sách), No13 (LS Người dùng)
    6	    StatisticController.php	    No14 (Thống kê)

## 🛠️ 3. QUY ĐỊNH VỀ MODEL (CỰC KỲ QUAN TRỌNG)

    Vì nhiều người dùng chung 1 file Model, yêu cầu tuân thủ quy tắc "Add-Only":

    Vùng làm việc:

        model/admin.php: No 1, 2 dùng.

        model/book.php: No 3, 4, 5 dùng.

        model/user.php: No 6, 7, 8 dùng.

        model/transaction.php: No 9, 10, 11, 12, 13, 14 dùng.

    Quy tắc đặt tên hàm: Phải có tiền tố số No để không trùng nhau.

        Ví dụ No 4 viết hàm thêm sách: function no4_insertBook($data) { ... }

    Cấm: Tuyệt đối không sửa hoặc xóa hàm của người khác trong file Model.

## 🤖 4. QUY TRÌNH PHÁT TRIỂN

### Common Files: Cấm tự ý sửa db.php và define.php. Mọi thay đổi phải thông báo len nhom

### Database:

        Dùng chung file database.sql ở thư mục gốc.

        Nếu ai sửa DB (thêm cột, đổi kiểu dữ liệu), phải cập nhật file .sql và thông báo ngay cho 13 người còn lại.

### API Format: Tất cả Controller phải trả về dữ liệu dạng JSON. Sử dụng hàm sendResponse() trong file helper.php đã viết.

    code JSON
        {
        "status": 200,
        "message": "Thành công",
        "data": [...]
        }

### Thống nhất về Password (Bảo mật)

    Luật: Tuyệt đối không lưu mật khẩu dạng chữ thuần (plain text) hoặc MD5.

    Cách làm:

        Khi Đăng ký/Reset: Dùng hàm password_hash($password, PASSWORD_DEFAULT).

        Khi Đăng nhập: Dùng hàm password_verify($password, $hash_tu_db).

### Thống nhất về Định dạng Ngày tháng (Database)

    MySQL rất khắt khe với kiểu dữ liệu DATE và DATETIME.

    Luật: Luôn luôn dùng định dạng YYYY-MM-DD (Ví dụ: 2025-12-30) khi gửi dữ liệu lên Server và lưu vào Database.

    Lưu ý: Nếu Frontend dùng các bộ chọn ngày (Datepicker) hiển thị kiểu DD/MM/YYYY, thì trước khi gửi API, người làm Frontend phải format lại về YYYY-MM-DD.

## ⚠️ 5. LƯU Ý VỀ DEADLINE

    Các chức năng Thêm/Sửa (No 4, 5, 7, 8, 11) phải hoàn thành trước để có dữ liệu.

    Các chức năng Tìm kiếm/Thống kê (No 10, 14) hoàn thành sau cùng dựa trên dữ liệu hiện có.

    Ai bị chậm tiến độ phải báo cáo trước 24h để Trưởng nhóm điều phối hỗ trợ.

    Nhung nguoi viet chung file co the trao doi rieng ve cach viet cho phu hop, tranh xung dot
