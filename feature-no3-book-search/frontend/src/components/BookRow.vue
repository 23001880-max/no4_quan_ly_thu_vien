<template>
  <tr class="book-row">
    <td>{{ book.name }}</td>
    <td>{{ book.author }}</td>
    <td>{{ book.category }}</td>
    <td>{{ book.quantity }}</td>
    <td>
      <button @click="handleDelete" class="btn btn-danger">Delete</button>
    </td>
  </tr>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
  book: {
    type: Object,
    required: true
  }
});

const emit = defineEmits(['delete']);

const handleDelete = () => {
  if (confirm(`Are you sure you want to delete "${props.book.name}"?`)) {
    emit('delete', props.book.id);
  }
};
</script>

<style scoped>
.book-row:hover {
  background-color: #f5f5f5;
}

.btn {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.btn-danger {
  background-color: #dc3545;
  color: white;
}

.btn-danger:hover {
  background-color: #c82333;
}
</style>
