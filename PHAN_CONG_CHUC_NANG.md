# Phân Công Nhiệm Vụ - Hệ Thống Quản Lý Thư Viện

## No1 - Trần Viết Thành

### Chức năng: Đăng nhập (Login)

**FE:**

- File: `/final-frontend/src/pages/auth/Login.vue`
- File: `/final-frontend/src/pages/home/Home.vue`
  - Function: `logout()`
- File: `/final-frontend/src/api/authService.js`
  - Function: `login()`

## No2 - Nguyễn Minh Tú

### Chức năng: Reset Password

**FE:**

- File: `/final-frontend/src/pages/auth/ResetPassword.vue`
- File: `/final-frontend/src/pages/auth/AdminReset.vue`
- File: `/final-frontend/src/api/authService.js`
  - Function: `requestReset()`
  - Function: `listPendingResets()`
  - Function: `resetPassword()`

## No3 - Trần Trọng Tuấn

### Chức năng: Tìm kiếm sách (Book Search)

**FE:**

- File: `/final-frontend/src/pages/books/BookSearch.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `searchBooks()`
  - Function: `deleteBook()`
  - Function: `getBorrowedBooks()`

## No4 - Đinh Trường An

### Chức năng: Đăng ký sách (Book Create)

**FE:**

- File: `/final-frontend/src/pages/books/BookCreate.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `createBook()`

## No5 - Hoàng Khánh An

### Chức năng: Sửa sách (Book Edit)

**FE:**

- File: `/final-frontend/src/pages/books/BookEdit.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `getBookDetail()`
  - Function: `updateBook()`

## No6 - Lê Quý Công

### Chức năng: Tìm kiếm người dùng (User Search)

**FE:**

- File: `/final-frontend/src/pages/users/UserSearch.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `searchUsers()`
  - Function: `deleteUser()`

## No7 - Trần Hoàng Đạt

### Chức năng: Đăng ký người dùng (User Create)

**FE:**

- File: `/final-frontend/src/pages/users/UserCreate.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `checkIdentityCode()`
  - Function: `createUser()`

## No8 - Phạm Quý Đô

### Chức năng: Sửa người dùng (User Edit)

**FE:**

- File: `/final-frontend/src/pages/users/UserEdit.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `getUserById()`
  - Function: `updateUser()`

## No9 - Mai Hoàng Đức

### Chức năng: Quản lý mượn trả (Ledger List)

**FE:**

- File: `/final-frontend/src/pages/ledger/LedgerList.vue`
- File: `/final-frontend/src/api/ledgerService.js`
  - Function: `getInitialData()`
  - Function: `searchAdvanced()`

## No10 - Nguyễn Minh Đức

### Chức năng: Sổ cái nâng cao (Ledger Advanced)

**FE:**

- File: `/final-frontend/src/pages/ledger/LedgerAdvanced.vue`
- File: `/final-frontend/src/api/ledgerService.js`
  - Function: `searchAdvanced()`
  - Function: `getInitialData()`

## No11 - Bùi Xuân Hoà

### Chức năng: Mượn sách (Borrow Book)

**FE:**

- File: `/final-frontend/src/pages/borrow/BorrowBook.vue`
- File: `/final-frontend/src/api/borrowService.js`

## No12 - Chu Việt Hoàng

### Chức năng: Lịch sử mượn sách (Book Borrow History)

**FE:**

- File: `/final-frontend/src/pages/books/BookBorrowHistory.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `getSearchOptions()`
  - Function: `searchBorrowHistory()`

## No13 - Phạm Dương Hoàng

### Chức năng: Lịch sử mượn người dùng (User Borrow History)

**FE:**

- File: `/final-frontend/src/pages/users/UserBorrowHistory.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `getHistoryMeta()`
  - Function: `getUserBorrowHistory()`

## No14 - Mai Thúy Hồng

### Chức năng: Thống kê (Statistics)

**FE:**

- File: `/final-frontend/src/pages/home/Home.vue`
  - Function: `fetchStatistics()`
- File: `/final-frontend/src/api/statisticsService.js`
  - Function: `getBookBorrowCount()`

---

## Ghi chú

- **File Page (.vue)**: Mỗi thành viên có file riêng, không cần liệt kê function.
- **File API (.js)**:
  - Nếu file dùng chung (bookService, userService, authService, ledgerService) => Ghi rõ function của từng người để tránh xung đột.
  - Nếu file dùng riêng (borrowService, statisticsService) => Không cần ghi function.
