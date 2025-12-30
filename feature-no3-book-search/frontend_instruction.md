
# Frontend Instruction – Vue.js

## Goal
Build the **frontend** of a web-based book management & search system using **Vue.js** with clear component separation.

---

## Core Responsibilities
- Render search form
- Display book list
- Handle pagination
- Add and delete books via API
- Maintain application state

---

## Component Architecture (Mandatory)

### 1. BookSearchPage.vue (Parent)
- Holds global state:
  - books
  - search parameters (category, keyword)
  - current page
  - total records
  - loading state
- Calls backend APIs
- Passes props to children
- Listens to emitted events

---

### 2. BookSearchForm.vue
**Responsibilities**
- Category select box
- Keyword input (max 16 chars)
- Emits:
  ```js
  { category, keyword }
  ```

**Rules**
- Keyword optional
- Category optional
- Submitting resets page to 1

---

### 3. BookList.vue
**Responsibilities**
- Receives array of books
- Renders table header
- Uses `BookRow` for each record
- Emits delete event upward

---

### 4. BookRow.vue
**Responsibilities**
- Display one book record
- Delete button
- Show JS `confirm()` before delete
- Emit book ID on delete

---

### 5. Pagination.vue
**Responsibilities**
- Display page numbers
- Page size = 8
- Emits selected page number
- Preserve search state

---

### 6. AddBookForm.vue
**Responsibilities**
- Form to add a new book
- Basic validation
- Submit to backend
- Refresh list after success

---

## UI Rules
- Initial load fetches all books
- Delete refreshes current page
- Search resets page
- Pagination keeps filters

---

## Constraints
- No authentication
- No borrow logic
- No soft delete
- No global state library required

---

## End of Frontend Instruction
