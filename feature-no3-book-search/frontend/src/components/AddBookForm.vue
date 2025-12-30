<template>
  <div class="add-book-form">
    <h3>Add New Book</h3>
    <form @submit.prevent="handleSubmit" class="form-container">
      <div class="form-group">
        <label for="name">Title <span class="required">*</span></label>
        <input
          type="text"
          id="name"
          v-model="formData.name"
          :class="{ 'is-invalid': errors.name }"
          required
        />
        <div v-if="errors.name" class="error-message">{{ errors.name }}</div>
      </div>

      <div class="form-group">
        <label for="author">Author <span class="required">*</span></label>
        <input
          type="text"
          id="author"
          v-model="formData.author"
          :class="{ 'is-invalid': errors.author }"
          required
        />
        <div v-if="errors.author" class="error-message">{{ errors.author }}</div>
      </div>

      <div class="form-group">
        <label for="category">Category <span class="required">*</span></label>
        <select
          id="category"
          v-model="formData.category"
          :class="{ 'is-invalid': errors.category }"
          required
        >
          <option value="" disabled>Select a category</option>
          <option v-for="category in categories" :key="category" :value="category">
            {{ category }}
          </option>
        </select>
        <div v-if="errors.category" class="error-message">{{ errors.category }}</div>
      </div>

      <div class="form-group">
        <label for="quantity">Quantity <span class="required">*</span></label>
        <input
          type="number"
          id="quantity"
          v-model.number="formData.quantity"
          min="1"
          :class="{ 'is-invalid': errors.quantity }"
          required
        />
        <div v-if="errors.quantity" class="error-message">{{ errors.quantity }}</div>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea
          id="description"
          v-model="formData.description"
          rows="3"
        ></textarea>
      </div>

      <div class="form-actions">
        <button type="button" @click="resetForm" class="btn btn-secondary">
          Reset
        </button>
        <button type="submit" :disabled="loading" class="btn btn-primary">
          <span v-if="loading">Adding...</span>
          <span v-else>Add Book</span>
        </button>
      </div>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { bookService } from '../services/api';

const emit = defineEmits(['book-added']);

const loading = ref(false);
const categories = ref([]);

const formData = ref({
  name: '',
  author: '',
  category: '',
  quantity: 1,
  description: ''
});

const errors = ref({
  name: '',
  author: '',
  category: '',
  quantity: ''
});

onMounted(async () => {
  try {
    categories.value = await bookService.getCategories();
    if (categories.value.length > 0) {
      formData.value.category = categories.value[0];
    }
  } catch (error) {
    console.error('Failed to load categories:', error);
  }
});

const validateForm = () => {
  let isValid = true;
  const newErrors = {
    name: '',
    author: '',
    category: '',
    quantity: ''
  };

  if (!formData.value.name.trim()) {
    newErrors.name = 'Title is required';
    isValid = false;
  }

  if (!formData.value.author.trim()) {
    newErrors.author = 'Author is required';
    isValid = false;
  }

  if (!formData.value.category) {
    newErrors.category = 'Please select a category';
    isValid = false;
  }

  if (!formData.value.quantity || formData.value.quantity < 1) {
    newErrors.quantity = 'Quantity must be at least 1';
    isValid = false;
  }

  errors.value = newErrors;
  return isValid;
};

const resetForm = () => {
  formData.value = {
    name: '',
    author: '',
    category: categories.value[0] || '',
    quantity: 1,
    description: ''
  };
  errors.value = {
    name: '',
    author: '',
    category: '',
    quantity: ''
  };
};

const handleSubmit = async () => {
  if (!validateForm() || loading.value) return;

  try {
    loading.value = true;
    await bookService.addBook({
      ...formData.value,
      // Ensure quantity is a number
      quantity: Number(formData.value.quantity)
    });
    
    // Reset form on success
    resetForm();
    // Emit event to parent
    emit('book-added');
    
    // Show success message
    alert('Book added successfully!');
  } catch (error) {
    console.error('Failed to add book:', error);
    alert('Failed to add book. Please try again.');
  } finally {
    loading.value = false;
  }
};
</script>

<style scoped>
.add-book-form {
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  padding: 1.5rem;
  margin-bottom: 2rem;
}

.add-book-form h3 {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: #2c3e50;
  font-size: 1.25rem;
  font-weight: 600;
}

.form-container {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
  gap: 1rem;
}

.form-group {
  margin-bottom: 1rem;
}

.form-group label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 500;
  color: #4a5568;
}

.required {
  color: #e53e3e;
}

input[type="text"],
input[type="number"],
select,
textarea {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid #e2e8f0;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  transition: border-color 0.2s;
}

input[type="text"]:focus,
input[type="number"]:focus,
select:focus,
textarea:focus {
  outline: none;
  border-color: #4a90e2;
  box-shadow: 0 0 0 1px #4a90e2;
}

textarea {
  min-height: 100px;
  resize: vertical;
}

.is-invalid {
  border-color: #e53e3e !important;
}

.error-message {
  color: #e53e3e;
  font-size: 0.75rem;
  margin-top: 0.25rem;
}

.form-actions {
  grid-column: 1 / -1;
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
  margin-top: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e2e8f0;
}

.btn {
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 0.375rem;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
}

.btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-primary {
  background-color: #4a90e2;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background-color: #3b7bc9;
}

.btn-secondary {
  background-color: #e2e8f0;
  color: #4a5568;
}

.btn-secondary:hover {
  background-color: #cbd5e0;
}
</style>
