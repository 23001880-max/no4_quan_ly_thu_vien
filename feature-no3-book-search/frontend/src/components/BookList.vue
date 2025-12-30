<template>
  <div class="book-list">
    <div v-if="loading" class="loading">Loading books...</div>
    <div v-else-if="books.length === 0" class="no-books">No books found.</div>
    <table v-else class="book-table">
      <thead>
        <tr>
          <th>Title</th>
          <th>Author</th>
          <th>Category</th>
          <th>Quantity</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <BookRow 
          v-for="book in books" 
          :key="book.id" 
          :book="book" 
          @delete="$emit('delete', $event)" 
        />
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';
import BookRow from './BookRow.vue';

defineProps({
  books: {
    type: Array,
    required: true
  },
  loading: {
    type: Boolean,
    default: false
  }
});

defineEmits(['delete']);
</script>

<style scoped>
.book-list {
  margin: 1.5rem 0;
}

.loading,
.no-books {
  text-align: center;
  padding: 2rem;
  color: #666;
  background-color: #f8f9fa;
  border-radius: 4px;
}

.book-table {
  width: 100%;
  border-collapse: collapse;
  margin: 1rem 0;
  font-size: 0.9rem;
}

.book-table th,
.book-table td {
  padding: 0.75rem;
  text-align: left;
  border-bottom: 1px solid #dee2e6;
}

.book-table th {
  background-color: #f8f9fa;
  font-weight: 600;
  color: #333;
}
</style>
