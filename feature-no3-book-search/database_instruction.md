
# Database Instruction – MySQL

## Goal
Define a minimal, efficient database schema for the book search system.

---

## Table: books
```sql
CREATE TABLE books (
  id INT(10) AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(250),
  category CHAR(10),
  author VARCHAR(250),
  quantity INT(3),
  avatar VARCHAR(250),
  description TEXT,
  updated DATETIME,
  created DATETIME
);
```

---

## Category Values (Enum-like)
Stored directly in `books.category`:

```text
SCIENCE
NOVEL
MANGA
TEXTBOOK
```

No category table is used.

---

## Index Recommendations
```sql
CREATE INDEX idx_books_name ON books(name);
CREATE INDEX idx_books_description ON books(description);
CREATE INDEX idx_books_category ON books(category);
```

---

## Notes
- Hard delete only
- No foreign keys
- No borrow-related tables
- Schema optimized for LIKE search

---

## End of Database Instruction
