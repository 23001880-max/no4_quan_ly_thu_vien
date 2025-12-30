<template>
  <div class="book-search-page">
    <h1>Book Search</h1>
    
    <!-- Search Form -->
    <BookSearchForm 
      @search="handleSearch"
      class="search-section"
    />
    
    <!-- Add Book Button -->
    <div class="action-buttons">
      <button 
        @click="showAddForm = !showAddForm" 
        class="btn btn-primary"
      >
        {{ showAddForm ? 'Hide Form' : 'Add New Book' }}
      </button>
    </div>
    
    <!-- Add Book Form -->
    <div v-if="showAddForm" class="add-book-section">
      <AddBookForm @book-added="handleBookAdded" />
    </div>
    
    <!-- Error Message -->
    <div v-if="errorMessage" class="error-message">
      {{ errorMessage }}
    </div>
    
    <!-- Book List -->
    <div class="book-list-section">
      <BookList 
        :books="books" 
        :loading="loading" 
        @delete="handleDeleteBook"
      />
    </div>
    
    <!-- Pagination -->
    <Pagination 
      v-if="pagination.totalPages > 1"
      :current-page="pagination.currentPage"
      :total-pages="pagination.totalPages"
      @page-change="handlePageChange"
    />
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import BookSearchForm from '@/components/BookSearchForm.vue';
import BookList from '@/components/BookList.vue';
import Pagination from '@/components/Pagination.vue';
import AddBookForm from '@/components/AddBookForm.vue';
import { bookService } from '@/services/api';

// State
const books = ref([]);
const loading = ref(false);
const showAddForm = ref(false);

// Pagination state
const pagination = ref({
  currentPage: 1,
  totalPages: 1,
  totalItems: 0,
  itemsPerPage: 8
});

// Search filters
const filters = ref({
  category: '',
  keyword: ''
});

// Fetch books when component mounts
onMounted(() => {
  fetchBooks();
});

// Add error message ref at the top with other refs
const errorMessage = ref('');

// Fetch books from API
const fetchBooks = async () => {
  console.log('Fetching books with params:', { ...filters.value, page: pagination.value.currentPage });
  try {
    loading.value = true;
    errorMessage.value = '';
    
    const response = await bookService.searchBooks({
      ...filters.value,
      page: pagination.value.currentPage
    });
    
    console.log('API Response:', response);
    
    // The response is already the data object from the API
    books.value = response.books || [];
    
    // Update pagination
    pagination.value = {
      currentPage: parseInt(response.pagination.current_page) || 1,
      totalPages: parseInt(response.pagination.total_pages) || 1,
      totalItems: parseInt(response.pagination.total) || 0,
      itemsPerPage: parseInt(response.pagination.per_page) || 8
    };
    
  } catch (error) {
    console.error('Error fetching books:', error);
    errorMessage.value = 'Failed to load books. Please try again.';
  } finally {
    loading.value = false;
  }
};

// Handle search form submission
const handleSearch = (searchParams) => {
  filters.value = { ...searchParams };
  pagination.value.currentPage = 1; // Reset to first page on new search
  fetchBooks();
};

// Handle page change
const handlePageChange = (page) => {
  pagination.value.currentPage = page;
  fetchBooks();
};

// Handle book deletion
const handleDeleteBook = async (bookId) => {
  try {
    if (!confirm('Are you sure you want to delete this book?')) return;
    
    await bookService.deleteBook(bookId);
    
    // Refresh the book list
    // If it was the last item on the page, go to previous page
    if (books.value.length === 1 && pagination.value.currentPage > 1) {
      pagination.value.currentPage--;
    }
    
    fetchBooks();
  } catch (error) {
    console.error('Failed to delete book:', error);
    alert('Failed to delete book. Please try again.');
  }
};

// Handle book added event
const handleBookAdded = () => {
  showAddForm.value = false;
  
  // If we're not on the first page, go there to see the newly added book
  if (pagination.value.currentPage !== 1) {
    pagination.value.currentPage = 1;
  }
  
  // Refresh the book list
  fetchBooks();
};
</script>

<style scoped>
.error-message {
  background-color: #ffebee;
  color: #c62828;
  padding: 12px;
  border-radius: 4px;
  margin: 16px 0;
  border-left: 4px solid #c62828;
}

.book-search-page {
  max-width: 1200px;
  margin: 0 auto;
  padding: 1.5rem;
}

h1 {
  color: #2c3e50;
  margin-bottom: 1.5rem;
  text-align: center;
  font-size: 2rem;
  font-weight: 600;
}

.search-section {
  margin-bottom: 1.5rem;
  background-color: #fff;
  padding: 1.5rem;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.action-buttons {
  margin-bottom: 1.5rem;
  display: flex;
  justify-content: flex-end;
}

.add-book-section {
  margin-bottom: 2rem;
  animation: fadeIn 0.3s ease-in-out;
}

.book-list-section {
  margin-bottom: 2rem;
  background-color: #fff;
  border-radius: 8px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  overflow: hidden;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .book-search-page {
    padding: 1rem;
  }
  
  h1 {
    font-size: 1.75rem;
  }
  
  .search-section,
  .book-list-section {
    padding: 1rem;
  }
}

/* Loading animation */
@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.loading {
  animation: pulse 1.5s ease-in-out infinite;
  text-align: center;
  padding: 2rem;
  color: #4a5568;
}
</style>
