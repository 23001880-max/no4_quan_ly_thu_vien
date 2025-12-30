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
```
