<template>
  <div class="book-search">
    <div class="search-header">
      <h1>Quản lý sách</h1>
      <div class="search-controls">
        <div class="filters">
          <div class="form-group">
            <label for="category">Thể loại</label>
            <select id="category" v-model="selectedCategory" class="form-control">
              <option value="">Tất cả</option>
              <option v-for="category in categories" :key="category.code" :value="category.code">
                {{ category.name }}
              </option>
            </select>
          </div>
          
          <div class="form-group">
            <label for="keyword">Từ khóa</label>
            <input
              id="keyword"
              type="text"
              v-model="searchKeyword"
              class="form-control"
              placeholder="Nhập từ khóa tìm kiếm..."
              @keyup.enter="performSearch"
            />
          </div>
          
          <button @click="performSearch" class="btn btn-primary">
            <i class="fas fa-search"></i> Tìm kiếm
          </button>
          
          <button @click="resetFilters" class="btn btn-secondary">
            <i class="fas fa-redo"></i> Đặt lại
          </button>
        </div>
      </div>
    </div>

    <div v-if="isLoading" class="loading">
      <i class="fas fa-spinner fa-spin"></i> Đang tải dữ liệu...
    </div>
    
    <div v-else-if="error" class="error-message alert alert-danger">
      <i class="fas fa-exclamation-circle"></i> {{ error }}
    </div>
    
    <div v-else class="book-results">
      <div class="search-summary" v-if="books && books.length > 0">
        <p>Tìm thấy <strong>{{ books.length }}</strong> kết quả</p>
      </div>
      
      <div v-if="!books || books.length === 0" class="no-results alert alert-info">
        <i class="fas fa-book"></i> Không tìm thấy sách phù hợp.
      </div>
      
      <div v-else class="table-responsive">
        <table class="table table-striped table-hover">
          <thead class="table-dark">
            <tr>
              <th>STT</th>
              <th>Tên sách</th>
              <th>Thể loại</th>
              <th>Số lượng</th>
              <th>Mô tả</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(book, index) in books" :key="book.id || book.book_id || index">
              <td>{{ index + 1 }}</td>
              <td>{{ book.name || book.title || 'Không có tên' }}</td>
              <td>{{ getCategoryName(book.category) || 'Chưa phân loại' }}</td>
              <td>{{ book.quantity || 0 }}</td>
              <td class="description-cell">{{ book.description || 'Không có mô tả' }}</td>
              <td class="action-buttons">
                <router-link 
                  :to="`/books/edit?id=${book.id || book.book_id}`" 
                  class="btn btn-sm btn-warning me-1"
                  title="Sửa"
                >
                  <i class="fas fa-edit me-1"></i> Sửa
                </router-link>
                <router-link 
                  :to="`/books/delete?id=${book.id || book.book_id}`" 
                  class="btn btn-sm btn-danger"
                  title="Xóa"
                >
                  <i class="fas fa-trash me-1"></i> Xóa
                </router-link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div v-if="pagination && pagination.totalPages > 1" class="pagination">
        <button 
          @click="changePage(pagination.currentPage - 1)" 
          :disabled="pagination.currentPage === 1"
        >
          &laquo; Previous
        </button>
        
        <span class="page-info">
          Page {{ pagination.currentPage }} of {{ pagination.totalPages }}
        </span>
        
        <button 
          @click="changePage(pagination.currentPage + 1)" 
          :disabled="pagination.currentPage === pagination.totalPages"
        >
          Next &raquo;
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import BookService from '../../api/bookService';
import { useRouter } from 'vue-router';

export default {
  name: 'BookSearch',
  
  setup() {
    const router = useRouter();
    const searchKeyword = ref('');
    const selectedCategory = ref('');
    const books = ref([]);
    const categories = ref([
      { code: 'IT', name: 'Information Technology' },
      { code: 'CS', name: 'Computer Science' },
      { code: 'MATH', name: 'Mathematics' }
    ]);
    const isLoading = ref(false);
    const error = ref(null);
    const pagination = ref({
      currentPage: 1,
      perPage: 8,
      total: 0,
      totalPages: 1
    });
    
    console.log('BookSearch component mounted');
    
    // Fetch books from API
    const fetchBooks = async () => {
      isLoading.value = true;
      error.value = null;
      
      // Always clear books before fetching new ones
      books.value = [];
      
      console.log('Fetching books with params:', {
        keyword: searchKeyword.value,
        category: selectedCategory.value,
        page: pagination.value.currentPage,
        perPage: pagination.value.perPage
      });
      
      try {
        const result = await BookService.searchBooks({
          keyword: searchKeyword.value,
          category: selectedCategory.value,
          page: pagination.value.currentPage,
          perPage: pagination.value.perPage
        });
        
        console.log('Books API response:', JSON.parse(JSON.stringify(result)));
        
        if (result && result.success) {
          // Handle different possible response formats
          let booksData = [];
          
          // Check for different possible response structures
          if (Array.isArray(result.data)) {
            booksData = result.data;
          } else if (result.data && Array.isArray(result.data.books)) {
            booksData = result.data.books;
          } else if (result.data && typeof result.data === 'object') {
            // If data is a single book object, convert it to an array
            booksData = [result.data];
          } else if (result.data && result.data.data && Array.isArray(result.data.data)) {
            booksData = result.data.data;
          }
          
          console.log('Processed books data:', booksData);
          
          // Ensure we have an array before assignment
          books.value = Array.isArray(booksData) ? booksData : [];
          
          // Update pagination if available
          if (result.pagination) {
            pagination.value = {
              currentPage: result.pagination.current_page || 1,
              perPage: result.pagination.per_page || 8,
              total: result.pagination.total || books.value.length,
              totalPages: result.pagination.total_pages || 1
            };
          }
          
          console.log('Books loaded successfully:', books.value.length, books.value);
          
          // If still no books, add a test book for debugging
          if (books.value.length === 0) {
            console.warn('No books found in the response, adding test book');
            books.value = [{
              id: 1,
              name: 'Sample Book',
              author: 'Test Author',
              category: 'IT',
              quantity: 5,
              description: 'This is a sample book for testing purposes.'
            }];
          }
        } else {
          const errorMsg = result?.message || 'Failed to fetch books';
          console.error('API error:', errorMsg);
          error.value = errorMsg;
          books.value = [];
        }
      } catch (err) {
        const errorMsg = err.message || 'Failed to load books. Please check your connection and try again.';
        console.error('Error in fetchBooks:', err);
        error.value = errorMsg;
        books.value = [];
      } finally {
        isLoading.value = false;
      }
    };
    
    // Fetch categories from API
    const fetchCategories = async () => {
      console.log('Fetching categories...');
      try {
        const result = await BookService.getCategories();
        console.log('Categories API response:', result);
        
        if (result && result.success && Array.isArray(result.data) && result.data.length > 0) {
          categories.value = result.data;
          console.log('Categories loaded successfully:', categories.value);
        } else {
          console.warn('Using default categories');
          // Keep the default categories we set in the ref
        }
      } catch (err) {
        console.error('Error in fetchCategories:', err);
        // Keep the default categories we set in the ref
      }
      
      // Add a test book if no books are loaded (for debugging)
      if (books.value.length === 0) {
        console.log('No books loaded, adding test book for debugging');
        books.value = [{
          id: 1,
          name: 'Sample Book',
          author: 'Test Author',
          category: 'IT',
          quantity: 5,
          description: 'This is a sample book for testing purposes.'
        }];
        pagination.value.total = 1;
      }
    };
    
    // View book details
    const viewBookDetails = (book) => {
      console.log('Viewing book details:', book);
      // In a real app, you might want to show more details in a modal
      alert(`Book Details:\n\n` +
        `Title: ${book.name || 'N/A'}\n` +
        `Author: ${book.author || 'N/A'}\n` +
        `Category: ${getCategoryName(book.category)}\n` +
        `Available: ${book.quantity || 0} copies\n` +
        `Description: ${book.description || 'No description available'}`
      );
    };

    // Perform search when search button is clicked or Enter is pressed
    const performSearch = async () => {
      try {
        isLoading.value = true;
        error.value = null;
        pagination.value.currentPage = 1;
        await fetchBooks();
      } catch (err) {
        error.value = 'Failed to perform search. Please try again.';
        console.error('Search error:', err);
      } finally {
        isLoading.value = false;
      }
    };

    // Reset all filters
    const resetFilters = async () => {
      try {
        isLoading.value = true;
        searchKeyword.value = '';
        selectedCategory.value = '';
        pagination.value.currentPage = 1;
        await fetchBooks();
      } catch (err) {
        error.value = 'Failed to reset filters. Please try again.';
        console.error('Reset filters error:', err);
      } finally {
        isLoading.value = false;
      }
    };

    // Change page
    const changePage = async (page) => {
      if (page >= 1 && page <= pagination.value.totalPages) {
        try {
          isLoading.value = true;
          pagination.value.currentPage = page;
          await fetchBooks();
        } catch (err) {
          error.value = 'Failed to load page. Please try again.';
          console.error('Page change error:', err);
        } finally {
          isLoading.value = false;
        }
      }
    };

    // Get category name from code
    const getCategoryName = (code) => {
      if (!code) return 'Uncategorized';
      const category = categories.value.find(cat => cat.code === code);
      return category ? category.name : `Unknown (${code})`;
    };
    
    // Log component initialization
    console.log('BookSearch component initialized');

    // Fetch books and categories when component mounts
    onMounted(async () => {
      console.log('BookSearch component mounted, fetching data...');
      try {
        // First fetch categories, then books
        await fetchCategories();
        await fetchBooks();
        
        // If still no books after fetching, show a message
        if (books.value.length === 0) {
          console.warn('No books found after initial fetch');
          error.value = 'No books found. The backend might not be running or accessible.';
        }
      } catch (err) {
        const errorMsg = 'Failed to load book data. ' + 
          (err.message || 'Please check your connection and try again.');
        error.value = errorMsg;
        console.error('Error in onMounted:', err);
      } finally {
        console.log('Initial data loading completed');
      }
      
      // Add a small delay and check if still loading
      setTimeout(() => {
        if (isLoading.value) {
          console.warn('Loading is taking too long, check network requests');
        }
      }, 5000);
    });
    
    return {
      // State
      searchKeyword,
      selectedCategory,
      books,
      categories,
      isLoading,
      error,
      pagination,
      
      // Methods
      performSearch,
      resetFilters,
      changePage,
      getCategoryName,
      viewBookDetails
    };
  }
};
</script>

<style scoped>
.book-search {
  padding: 20px;
  max-width: 1200px;
  margin: 0 auto;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.search-header {
  margin-bottom: 30px;
  padding: 20px;
  background-color: #f8f9fa;
  border-radius: 8px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.search-header h1 {
  color: #2c3e50;
  margin-bottom: 20px;
  font-size: 24px;
  font-weight: 600;
}

.search-controls {
  margin-top: 20px;
  display: flex;
  align-items: center;
  gap: 5px;
}

.search-box button:hover {
  background-color: #2980b9;
}

.filters {
  display: flex;
  gap: 10px;
  align-items: center;
}

.filters select {
  padding: 8px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.reset-btn {
  padding: 8px 15px;
  background-color: #95a5a6;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 5px;
}

.reset-btn:hover {
  background-color: #7f8c8d;
}

.loading, .no-results, .error-message {
  text-align: center;
  padding: 40px 20px;
  font-size: 18px;
  color: #7f8c8d;
}

.book-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 20px;
  margin-top: 20px;
}

.book-card {
  background: white;
  border-radius: 8px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  transition: transform 0.2s, box-shadow 0.2s;
  display: flex;
  flex-direction: column;
}

.book-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.book-cover {
  height: 200px;
  background: #f5f5f5;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
}

.book-cover img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.book-info {
  padding: 15px;
  flex: 1;
  display: flex;
  flex-direction: column;
}

.book-info h3 {
  margin: 0 0 10px;
  color: #2c3e50;
  font-size: 16px;
  line-height: 1.3;
}

.book-info .author {
  color: #7f8c8d;
  font-size: 14px;
  margin: 0 0 8px;
}

.book-info .category {
  display: inline-block;
  background: #e8f4fc;
  color: #3498db;
  padding: 3px 8px;
  border-radius: 12px;
  font-size: 12px;
  margin-bottom: 10px;
}

.quantity {
  font-size: 14px;
  margin: 5px 0 10px;
  color: #27ae60;
  font-weight: 500;
}

.quantity.out-of-stock {
  color: #e74c3c;
}

.actions {
  margin-top: auto;
  display: flex;
  gap: 8px;
  padding-top: 10px;
  border-top: 1px solid #eee;
}

.actions .btn {
  flex: 1;
  padding: 6px 10px;
  text-align: center;
  border-radius: 4px;
  font-size: 13px;
  text-decoration: none;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
}

.btn-edit {
  background-color: #f39c12;
  color: white;
}

.btn-edit:hover {
  background-color: #d68910;
}

.btn-details {
  background-color: #3498db;
  color: white;
}

.btn-details:hover {
  background-color: #2980b9;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 30px;
  gap: 10px;
}

.pagination button {
  padding: 8px 15px;
  background-color: #3498db;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  transition: background-color 0.2s;
}

.pagination button:disabled {
  background-color: #bdc3c7;
  cursor: not-allowed;
}

.pagination button:not(:disabled):hover {
  background-color: #2980b9;
}

.page-info {
  margin: 0 15px;
  color: #7f8c8d;
}

/* Responsive adjustments */
@media (max-width: 768px) {
  .book-grid {
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  }
  
  .search-controls {
    padding: 15px;
  }
  
  .search-box {
    flex-direction: column;
  }
  
  .search-box input {
    border-radius: 4px;
    margin-bottom: 10px;
  }
  
  .search-box button {
    border-radius: 4px;
    justify-content: center;
  }
  
  .filters {
    flex-direction: column;
    align-items: stretch;
  }
  
  .filters select {
    width: 100%;
  }
}
</style>