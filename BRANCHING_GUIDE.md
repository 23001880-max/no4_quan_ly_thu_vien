# 🌳 HƯỚNG DẪN BRANCHING STRATEGY - DỰ ÁN QUẢN LÝ THƯ VIỆN

## 📊 CẤU TRÚC BRANCHES

```
main (protected - chỉ merge từ develop)
  ↑
  └── develop (protected - merge từ feature branches)
        ↑
        ├── feature-no1-login
        ├── feature-no2-reset-password
        ├── feature-no3-book-search
        ├── feature-no4-book-create
        ├── feature-no5-book-edit
        ├── feature-no6-user-search
        ├── feature-no7-user-create
        ├── feature-no8-user-edit
        ├── feature-no9-ledger-list
        ├── feature-no10-ledger-advanced
        ├── feature-no11-borrow-book
        ├── feature-no12-book-history
        ├── feature-no13-user-history
        └── feature-no14-statistics
```

---

## 🚀 HƯỚNG DẪN CHO TỪNG THÀNH VIÊN

### **BƯỚC 1: LẤY CODE MỚI NHẤT**

```bash
# Di chuyển vào thư mục dự án
cd D:\LTWeb\no4_quan_ly_thu_vien

# Lấy tất cả branches từ remote
git fetch origin

# Chuyển sang branch develop
git checkout develop

# Đảm bảo develop mới nhất
git pull origin develop
```

---

### **BƯỚC 2: TẠO BRANCH CÁ NHÂN**

**Quy tắc đặt tên:** `feature-no[X]-[mô-tả-ngắn]`

```bash
# Ví dụ cho từng người:

# No1 - Login
git checkout -b feature-no1-login

# No2 - Reset Password
git checkout -b feature-no2-reset-password

# No3 - Book Search
git checkout -b feature-no3-book-search

# No4 - Book Create
git checkout -b feature-no4-book-create

# No5 - Book Edit
git checkout -b feature-no5-book-edit

# No6 - User Search
git checkout -b feature-no6-user-search

# No7 - User Create
git checkout -b feature-no7-user-create

# No8 - User Edit
git checkout -b feature-no8-user-edit

# No9 - Ledger List
git checkout -b feature-no9-ledger-list

# No10 - Ledger Advanced
git checkout -b feature-no10-ledger-advanced

# No11 - Borrow Book
git checkout -b feature-no11-borrow-book

# No12 - Book Borrow History
git checkout -b feature-no12-book-history

# No13 - User Borrow History
git checkout -b feature-no13-user-history

# No14 - Statistics
git checkout -b feature-no14-statistics
```

---

### **BƯỚC 3: PUSH BRANCH LÊN REMOTE**

```bash
# Ví dụ No1
git push -u origin feature-no1-login
```

---

## 💼 QUY TRÌNH LÀM VIỆC HÀNG NGÀY

### **1. TRƯỚC KHI BẮT ĐẦU LÀM VIỆC**

```bash
# Đảm bảo đang ở branch của mình
git checkout feature-no1-login

# Lấy code mới nhất từ develop (để tránh conflict)
git fetch origin
git merge origin/develop
```

---

### **2. TRONG KHI LÀM VIỆC**

```bash
# Xem file đã thay đổi
git status

# Thêm file cần commit
git add final-frontend/src/pages/auth/Login.vue
git add final-api/app/controller/AuthController.php

# Hoặc thêm tất cả
git add .

# Commit với message rõ ràng
git commit -m "[NO1] Implement login form validation"

# Push lên branch của mình
git push origin feature-no1-login
```

---

### **3. FORMAT COMMIT MESSAGE**

**Quy tắc:** `[NOX] Mô tả ngắn gọn bằng tiếng Anh hoặc tiếng Việt`

**Ví dụ:**

```bash
git commit -m "[NO1] Add login page UI"
git commit -m "[NO1] Implement login API endpoint"
git commit -m "[NO1] Add form validation"
git commit -m "[NO4] Create book form with validation"
git commit -m "[NO10] Add advanced search filters"
git commit -m "[NO14] Implement statistics dashboard"
```

---

## 📤 TẠO PULL REQUEST (KHI HOÀN THÀNH)

### **BƯỚC 1: Đảm bảo code đã test**

```bash
# Kiểm tra lỗi syntax
npm run dev

# Nếu có lỗi, sửa trước khi tạo PR
```

---

### **BƯỚC 2: Tạo Pull Request trên GitHub/GitLab**

1. Vào repository trên GitHub/GitLab
2. Click **Pull requests** → **New pull request**
3. Chọn:
   - **Base:** `develop`
   - **Compare:** `feature-no1-login`
4. Điền thông tin:

```markdown
Title: [NO1] Implement Login Feature

## ✅ Chức năng đã hoàn thành

- Login form UI
- Form validation (email, password)
- API integration
- Error handling
- Remember me checkbox

## 📁 Files thay đổi

- final-frontend/src/pages/auth/Login.vue
- final-api/app/controller/AuthController.php
- final-api/app/model/Admin.php

## 🧪 Testing

- Tested on Chrome, Firefox
- Login with valid credentials ✅
- Login with invalid credentials ✅
- Form validation ✅

## 📸 Screenshots

[Đính kèm ảnh nếu có]
```

5. **Assign reviewer:** Chọn Trưởng nhóm hoặc người được chỉ định
6. Click **Create pull request**

---

## 🔍 CODE REVIEW & MERGE

### **Người review sẽ:**

1. Kiểm tra code
2. Test thử chức năng
3. Comment nếu cần sửa
4. Approve và merge vào `develop`

### **Nếu cần sửa:**

```bash
# Sửa code theo yêu cầu
git add .
git commit -m "[NO1] Fix validation bug"
git push origin feature-no1-login

# PR sẽ tự động cập nhật
```

---

## ⚠️ XỬ LÝ CONFLICT

### **Khi merge bị conflict:**

```bash
# Lấy code mới nhất từ develop
git fetch origin
git merge origin/develop

# Nếu có conflict, Git sẽ báo:
# CONFLICT (content): Merge conflict in final-api/app/model/Admin.php
```

### **Giải quyết:**

1. Mở file bị conflict
2. Tìm các dòng:

```php
<<<<<<< HEAD
// Code của bạn
=======
// Code từ develop
>>>>>>> origin/develop
```

3. Sửa lại cho đúng, xóa các dấu `<<<<`, `====`, `>>>>`
4. Commit:

```bash
git add final-api/app/model/Admin.php
git commit -m "[NO1] Resolve merge conflict"
git push origin feature-no1-login
```

---

## 📋 QUY TẮC BẮT BUỘC

### ✅ PHẢI LÀM:

- Luôn tạo PR để merge vào `develop`
- Commit message có format `[NOX]`
- Test kỹ trước khi tạo PR
- Cập nhật code từ `develop` thường xuyên

### ❌ KHÔNG ĐƯỢC LÀM:

- Push trực tiếp vào `main` hoặc `develop`
- Sửa code của người khác mà không thông báo
- Merge PR của chính mình (phải có người review)
- Xóa branch của người khác

---

## 🆘 LỆNH HỮU ÍCH

```bash
# Xem branch hiện tại
git branch

# Xem tất cả branches (kể cả remote)
git branch -a

# Chuyển branch
git checkout feature-no1-login

# Xem lịch sử commit
git log --oneline

# Hủy thay đổi chưa commit
git restore <file>

# Xem file đã thay đổi
git status

# Xem chi tiết thay đổi
git diff

# Lấy code mới nhất từ remote
git pull origin develop
```

---

## 📞 HỖ TRỢ

Nếu gặp vấn đề:

1. Đọc lại hướng dẫn
2. Hỏi Trưởng nhóm
3. Tham khảo: `final-api/ref/IMPORTANT.md`

---

## 🎯 CHECKLIST CÁ NHÂN

- [ ] Đã clone repository
- [ ] Đã checkout branch `develop`
- [ ] Đã tạo branch cá nhân `feature-no[X]-[name]`
- [ ] Đã push branch lên remote
- [ ] Đã đọc `IMPORTANT.md`
- [ ] Đã hiểu quy trình tạo PR
- [ ] Đã test commit và push thử

---

**Chúc các bạn làm việc hiệu quả! 🚀**
