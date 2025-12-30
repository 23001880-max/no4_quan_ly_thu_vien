
# Build Order & Execution Checklist (For AI)

Use this checklist to build the system **step by step**.  
Do not skip steps. Do not implement frontend before backend APIs are ready.

---

## Phase 1: Database Setup
- [ ] Create `books` table
- [ ] Insert at least 10 sample records
- [ ] Verify category values match enum-like rules
- [ ] Add indexes for name, description, category

---

## Phase 2: Backend Foundation
- [ ] Create database connection file (PDO)
- [ ] Enable JSON response headers
- [ ] Implement error handling utility

---

## Phase 3: Backend APIs

### 3.1 Search API
- [ ] Accept category, keyword, page
- [ ] Normalize keyword (trim, lowercase, max 16 chars)
- [ ] Split keyword into words
- [ ] Build dynamic SQL safely
- [ ] Apply ORDER BY id DESC
- [ ] Implement LIMIT / OFFSET
- [ ] Return data + total count

### 3.2 Add Book API
- [ ] Validate required fields
- [ ] Insert record
- [ ] Set created / updated timestamps
- [ ] Return JSON status

### 3.3 Delete Book API
- [ ] Validate ID
- [ ] Hard delete record
- [ ] Return JSON status

---

## Phase 4: Frontend Structure
- [ ] Create Vue project
- [ ] Create components folder
- [ ] Create API service module
- [ ] Define global constants (page size, categories)

---

## Phase 5: Frontend Components

### Core
- [ ] BookSearchPage.vue (state manager)
- [ ] BookSearchForm.vue
- [ ] BookList.vue
- [ ] BookRow.vue
- [ ] Pagination.vue
- [ ] AddBookForm.vue

---

## Phase 6: Integration
- [ ] Connect search form to API
- [ ] Wire pagination logic
- [ ] Implement delete flow with confirm
- [ ] Refresh data after add / delete

---

## Phase 7: Validation & UX
- [ ] Enforce keyword length
- [ ] Disable submit while loading
- [ ] Handle empty result state
- [ ] Show total result count

---

## Phase 8: Final Review
- [ ] No hardcoded API URLs
- [ ] No unused components
- [ ] No authentication logic
- [ ] No borrow logic
- [ ] Code is readable and documented

---

## End of Checklist
