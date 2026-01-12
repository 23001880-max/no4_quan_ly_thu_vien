# Phân Chia Vai Trò (Role Assignment)

## Pages (Vue Components)

```
src/
└── pages/
    ├── auth/
    │   ├── Login.vue                # No1
    │   └── ResetPassword.vue        # No2
    │
    ├── home/
    │   └── Home.vue                 # No1
    │
    ├── books/
    │   ├── BookSearch.vue           # No3
    │   ├── BookCreate.vue           # No4
    │   ├── BookEdit.vue             # No5
    │   └── BookBorrowHistory.vue    # No12
    │
    ├── users/
    │   ├── UserSearch.vue           # No6
    │   ├── UserCreate.vue           # No7
    │   ├── UserEdit.vue             # No8
    │   └── UserBorrowHistory.vue    # No13
    │
    ├── ledger/
    │   ├── LedgerList.vue           # No9
    │   └── LedgerAdvanced.vue       # No10
    │
    ├── borrow/
    │   └── BorrowBook.vue            # No11
    │
    └── statistics/
        └── Statistics.vue            # No14
```

## API Services

| Người | File API               |
| ----- | ---------------------- |
| No1   | `authService.js`       |
| No2   | `authService.js`       |
| No3   | `bookService.js`       |
| No4   | `bookService.js`       |
| No5   | `bookService.js`       |
| No6   | `userService.js`       |
| No7   | `userService.js`       |
| No8   | `userService.js`       |
| No9   | `ledgerService.js`     |
| No10  | `ledgerService.js`     |
| No11  | `borrowService.js`     |
| No12  | `bookService.js`       |
| No13  | `userService.js`       |
| No14  | `statisticsService.js` |

## Router

**Tất cả mọi người** cần cập nhật `src/routes/routes.js`:

- Thêm import component của mình
- Thay `component: null` → `component: () => import('../pages/.../TenFile.vue')`
