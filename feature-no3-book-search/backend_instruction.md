
# Backend Instruction – PHP (XAMPP)

## Goal
Build a **clean PHP backend** using **PDO** to support book search, add, and delete operations.

---

## API Endpoints

### 1. search_books.php
**Input**
- category (optional)
- keyword (optional)
- page (default = 1)

**Output**
```json
{
  "data": [],
  "total": 0
}
```

---

### 2. add_book.php
**Input**
- name
- category
- author
- quantity
- avatar
- description

**Behavior**
- Insert record into `books`
- Set `created` and `updated`
- Return success or error

---

### 3. delete_book.php
**Input**
- id

**Behavior**
- Hard delete
- Return success or error

---

## Search Logic (Mandatory)

### Keyword Processing
1. Trim keyword
2. Convert to lowercase
3. Max length: 16 chars
4. Split by whitespace

### SQL Rule
- AND between words
- OR between name / description

Example:
```sql
AND (name LIKE %word% OR description LIKE %word%)
```

---

## Pagination
- Page size = 8
- OFFSET = (page - 1) * 8
- LIMIT = 8
- Run separate COUNT query

---

## Database Rules
- Use prepared statements only
- No ORM
- No soft delete
- Always ORDER BY id DESC

---

## Error Handling
- Return JSON error messages
- Do not expose SQL details

---

## End of Backend Instruction
