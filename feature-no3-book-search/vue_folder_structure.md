
# Vue Folder Structure & Naming Conventions

This structure is **mandatory** for clarity and scalability.

---

## Root Structure
```
src/
├─ api/
│  └─ bookService.js
│
├─ components/
│  ├─ book/
│  │  ├─ BookList.vue
│  │  ├─ BookRow.vue
│  │  ├─ BookSearchForm.vue
│  │  └─ AddBookForm.vue
│  │
│  ├─ common/
│  │  └─ Pagination.vue
│
├─ pages/
│  └─ BookSearchPage.vue
│
├─ constants/
│  └─ categories.js
│
├─ App.vue
└─ main.js
```

---

## Naming Conventions

### Components
- PascalCase
- One component = one responsibility
- File name matches component name

Example:
```
BookSearchForm.vue
```

---

### Events
- kebab-case
- Describe action clearly

Example:
```js
this.$emit('search-submit', payload)
```

---

### Props
- camelCase
- Typed when possible

Example:
```js
props: {
  books: Array,
  total: Number
}
```

---

### API Service
**`bookService.js`**
- One method per endpoint
- No UI logic inside

Example methods:
- searchBooks()
- addBook()
- deleteBook()

---

### Constants
**`categories.js`**
```js
export const CATEGORIES = [
  'SCIENCE',
  'NOVEL',
  'MANGA',
  'TEXTBOOK'
];
```

---

## Design Rules
- Parent handles data fetching
- Child components emit events only
- No direct API calls inside row components
- Keep components small and readable

---

## End of Vue Structure Guide
