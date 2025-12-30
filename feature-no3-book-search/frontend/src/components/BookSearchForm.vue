<template>
  <form @submit.prevent="handleSubmit" class="search-form">
    <div class="form-group">
      <select v-model="formData.category" class="form-control">
        <option value="">All Categories</option>
        <option v-for="category in categories" :key="category" :value="category">
          {{ category }}
        </option>
      </select>
    </div>
    <div class="form-group">
      <input
        type="text"
        v-model="formData.keyword"
        placeholder="Search books..."
        maxlength="16"
        class="form-control"
      />
    </div>
    <button type="submit" class="btn btn-primary">Search</button>
  </form>
</template>

<script setup>
import { ref, onMounted, defineEmits } from 'vue';
import { bookService } from '../services/api';

const emit = defineEmits(['search']);

const formData = ref({
  category: '',
  keyword: ''
});

const categories = ref([]);

onMounted(async () => {
  try {
    categories.value = await bookService.getCategories();
  } catch (error) {
    console.error('Failed to load categories:', error);
  }
});

const handleSubmit = () => {
  emit('search', { 
    category: formData.value.category,
    keyword: formData.value.keyword.trim()
  });
};
</script>

<style scoped>
.search-form {
  display: flex;
  gap: 1rem;
  margin-bottom: 1.5rem;
  flex-wrap: wrap;
}

.form-group {
  flex: 1;
  min-width: 200px;
}

.form-control {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 1rem;
}

.btn {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
}

.btn-primary {
  background-color: #4CAF50;
  color: white;
}

.btn-primary:hover {
  background-color: #45a049;
}
</style>
