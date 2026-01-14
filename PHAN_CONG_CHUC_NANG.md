# Phân Công Nhiệm Vụ - Hệ Thống Quản Lý Thư Viện

## No1 - Trần Viết Thành

### Chức năng: Home và Đăng nhập (Login)

**FE:**

- File: `/final-frontend/src/pages/auth/Login.vue`
- File: `/final-frontend/src/pages/home/Home.vue`
  - Function: `logout()`
- File: `/final-frontend/src/api/authService.js`
  - Function: `login()`

**BE:**

- File: `/final-api/login.php`
- File: `/final-api/app/controller/AuthController.php`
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

**BE:**

- File: `/final-api/reset.php`
- File: `/final-api/app/controller/AuthController.php`
  - Function: `no2_requestResetPassword()`
  - Function: `no2_resetPassword()`

## No3 - Trần Trọng Tuấn

### Chức năng: Tìm kiếm sách (Book Search)

**FE:**

- File: `/final-frontend/src/pages/books/BookSearch.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `searchBooks()`
  - Function: `deleteBook()`
  - Function: `getBorrowedBooks()`

**BE:**

- File: `/final-api/books.php`
- File: `/final-api/app/controller/BookController.php`
  - Function: `search()`
  - Function: `delete()`
  - Function: `getBorrowedBooks()`

## No4 - Đinh Trường An

### Chức năng: Đăng ký sách (Book Create)

**FE:**

- File: `/final-frontend/src/pages/books/BookCreate.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `createBook()`

**BE:**

- File: `/final-api/books.php`
- File: `/final-api/app/controller/BookController.php`
  - Function: `create()`
- File: `/final-api/app/model/Book.php`
  - Function: `no4_insertBook()`
  - Function: `no4_checkBookExists()`

## No5 - Hoàng Khánh An

### Chức năng: Sửa sách (Book Edit)

**FE:**

- File: `/final-frontend/src/pages/books/BookEdit.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `getBookDetail()`
  - Function: `updateBook()`

**BE:**

- File: `/final-api/books.php`
- File: `/final-api/app/controller/BookController.php`
  - Function: `getDetail()`
  - Function: `update()`
- File: `/final-api/app/model/Book.php`
  - Function: `no5_updateBook()`

## No6 - Lê Quý Công

### Chức năng: Tìm kiếm người dùng (User Search)

**FE:**

- File: `/final-frontend/src/pages/users/UserSearch.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `searchUsers()`
  - Function: `deleteUser()`

**BE:**

- File: `/final-api/users.php`
- File: `/final-api/app/controller/UserController.php`
  - Function: `search()`
  - Function: `delete()`
- File: `/final-api/app/model/User.php`
  - Function: `no6_searchUsers()`
  - Function: `no6_deleteUser()`

## No7 - Trần Hoàng Đạt

### Chức năng: Đăng ký người dùng (User Create)

**FE:**

- File: `/final-frontend/src/pages/users/UserCreate.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `checkIdentityCode()`
  - Function: `createUser()`

**BE:**

- File: `/final-api/users.php`
- File: `/final-api/app/controller/UserController.php`
  - Function: `checkIdentityCode()`
  - Function: `create()`
- File: `/final-api/app/model/User.php`
  - Function: `no7_checkIdentityCodeExists()`
  - Function: `no7_insertUser()`

## No8 - Phạm Quý Đô

### Chức năng: Sửa người dùng (User Edit)

**FE:**

- File: `/final-frontend/src/pages/users/UserEdit.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `getUserById()`
  - Function: `updateUser()`

**BE:**

- File: `/final-api/users.php`
- File: `/final-api/app/controller/UserController.php`
  - Function: `getDetail()`
  - Function: `update()`
- File: `/final-api/app/model/User.php`
  - Function: `no8_checkIdentityCodeExistsExcept()`
  - Function: `no8_updateUser()`

## No9 - Mai Hoàng Đức

### Chức năng: Quản lý mượn trả (Ledger List)

**FE:**

- File: `/final-frontend/src/pages/ledger/LedgerList.vue`
- File: `/final-frontend/src/api/ledgerService.js`
  - Function: `getInitialData()`
  - Function: `searchAdvanced()`

**BE:**

- File: `/final-api/ledger.php`
- File: `/final-api/app/controller/LedgerController.php`
  - Function: `no9_list()`
  - Function: `no9_search()`
  - Function: `no9_returnBook()`
  - Function: `no9_getInitialData()`
- File: `/final-api/app/model/Transaction.php`
  - Function: `no9_getAllTransactions()`
  - Function: `no9_searchTransactions()`
  - Function: `no9_returnBook()`

## No10 - Nguyễn Minh Đức

### Chức năng: Sổ cái nâng cao (Ledger Advanced)

**FE:**

- File: `/final-frontend/src/pages/ledger/LedgerAdvanced.vue`
- File: `/final-frontend/src/api/ledgerService.js`
  - Function: `searchAdvanced()`
  - Function: `getInitialData()`

**BE:**

- File: `/final-api/ledger.php`
- File: `/final-api/app/controller/LedgerController.php`
  - Function: `advancedSearch()`
  - Function: `getInitialData()`
- File: `/final-api/app/model/Transaction.php`
  - Function: `no10_advancedSearch()`

## No11 - Bùi Xuân Hoà

### Chức năng: Mượn sách (Borrow Book)

**FE:**

- File: `/final-frontend/src/pages/borrow/BorrowBook.vue`
- File: `/final-frontend/src/api/borrowService.js`

**BE:**

- File: `/final-api/borrow.php`
- File: `/final-api/app/controller/BorrowController.php`
- File: `/final-api/app/model/Transaction.php`
  - Function: `no11_insertTransaction()`
  - Function: `no11_getOverdueUserIds()`
  - Function: `no11_isUserOverdue()`

## No12 - Chu Việt Hoàng

### Chức năng: Lịch sử mượn sách (Book Borrow History)

**FE:**

- File: `/final-frontend/src/pages/books/BookBorrowHistory.vue`
- File: `/final-frontend/src/api/bookService.js`
  - Function: `getSearchOptions()`
  - Function: `searchBorrowHistory()`

**BE:**

- File: `/final-api/ledger.php`
- File: `/final-api/app/controller/LedgerController.php`
  - Function: `searchBorrowHistory()`
- File: `/final-api/app/model/Transaction.php`
  - Function: `no12_searchBorrowHistory()`

## No13 - Phạm Dương Hoàng

### Chức năng: Lịch sử mượn người dùng (User Borrow History)

**FE:**

- File: `/final-frontend/src/pages/users/UserBorrowHistory.vue`
- File: `/final-frontend/src/api/userService.js`
  - Function: `getHistoryMeta()`
  - Function: `getUserBorrowHistory()`

**BE:**

- File: `/final-api/users.php`
- File: `/final-api/app/controller/UserController.php`
  - Function: `getUserBorrowHistory()`
- File: `/final-api/app/model/Transaction.php`
  - Function: `no13_getHistory()`
  - Function: `no13_getBooks()`
  - Function: `no13_getUsers()`

## No14 - Mai Thúy Hồng

### Chức năng: Thống kê (Statistics)

**FE:**

- File: `/final-frontend/src/pages/home/Home.vue`
  - Function: `fetchStatistics()`
- File: `/final-frontend/src/api/statisticsService.js`
  - Function: `getBookBorrowCount()`

**BE:**

- File: `/final-api/statistics.php`
- File: `/final-api/app/controller/StatisticController.php`

---
