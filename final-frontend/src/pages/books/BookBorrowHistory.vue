<template>
  <div class="book-history-container">
    <!-- HEADER -->
    <div class="page-header">
      <h1>📖 Lịch Sử Mượn Sách</h1>
    </div>

    <!-- DEBUG INFO (Xóa sau khi fix xong) -->
    <div v-if="debugMode" class="debug-info">
      <p><strong>Debug Info:</strong></p>
      <p>Books loaded: {{ bookOptions.length }}</p>
      <p>Users loaded: {{ userOptions.length }}</p>
      <p>Loading: {{ loading }}</p>
      <p>Error: {{ error }}</p>
    </div>

    <!-- SEARCH FORM -->
    <div class="search-form">
      <div class="form-row">
        <div class="form-group">
          <label>Sách</label>
          <select v-model="filters.book_id" class="form-control">
            <option value="">-- Tất cả --</option>
            <option v-for="book in bookOptions" :key="book.id" :value="book.id">
              {{ book.name }}
            </option>
          </select>
        </div>

        <div class="form-group">
          <label>Người dùng</label>
          <select v-model="filters.user_id" class="form-control">
            <option value="">-- Tất cả --</option>
            <option v-for="user in userOptions" :key="user.id" :value="user.id">
              {{ user.name }} ({{ user.identity_code }})
            </option>
          </select>
        </div>
      </div>

      <div class="form-actions">
        <button @click="resetForm" class="btn btn-secondary">Reset</button>
        <button @click="searchHistory" class="btn btn-primary">Tìm kiếm</button>
      </div>
    </div>

    <!-- LOADING STATE -->
    <div v-if="loading" class="loading">
      <div class="spinner"></div>
      <p>Đang tải dữ liệu...</p>
    </div>

    <!-- ERROR STATE -->
    <div v-if="error && !loading" class="error-message">
      ⚠️ {{ error }}
    </div>

    <!-- RESULTS -->
    <div v-if="!loading && !error && results.length > 0" class="results-section">
      <!-- Results Count -->
      <div class="results-header">
        <p>Số bản ghi tìm thấy: <strong>{{ pagination.total }}</strong></p>
      </div>

      <!-- Table -->
      <div class="table-wrapper">
        <table class="results-table">
          <thead>
            <tr>
              <th style="width: 60px">No</th>
              <th style="width: 200px">Tên sách</th>
              <th style="width: 100px">Số lần mượn</th>
              <th style="width: 250px">Thời gian dự kiến mượn</th>
              <th style="width: 150px">Thời điểm trả</th>
              <th style="width: 180px">Người mượn</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, index) in results" :key="item.id">
              <td>{{ (pagination.current_page - 1) * pagination.per_page + index + 1 }}</td>
              <td><strong>{{ item.book_name }}</strong></td>
              <td class="text-center">{{ item.borrow_count }}</td>
              <td>
                {{ formatDate(item.borrowed_date) }} ~ {{ formatDate(item.return_plan_date) }}
              </td>
              <td>
                {{ item.return_actual_date ? formatDate(item.return_actual_date) : '-' }}
              </td>
              <td>
                {{ item.user_name }}<br />
                <small class="text-muted">{{ item.user_code }}</small>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="pagination.total_pages > 1" class="pagination">
        <button 
          @click="changePage(pagination.current_page - 1)" 
          :disabled="pagination.current_page === 1"
          class="btn btn-sm"
        >
          ‹ Trước
        </button>
        <span class="page-info">
          Trang {{ pagination.current_page }} / {{ pagination.total_pages }}
        </span>
        <button 
          @click="changePage(pagination.current_page + 1)" 
          :disabled="pagination.current_page === pagination.total_pages"
          class="btn btn-sm"
        >
          Sau ›
        </button>
      </div>
    </div>

    <!-- EMPTY STATE -->
    <div v-if="!loading && !error && searched && results.length === 0" class="empty-state">
      <p>📭 Không tìm thấy kết quả phù hợp</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import bookService from '../../api/bookService';

// Debug mode (set false khi deploy)
const debugMode = ref(true);

// State
const bookOptions = ref([]);
const userOptions = ref([]);
const filters = ref({
  book_id: '',
  user_id: ''
});
const results = ref([]);
const pagination = ref({
  total: 0,
  total_pages: 1,
  current_page: 1,
  per_page: 10
});
const loading = ref(false);
const error = ref('');
const searched = ref(false);

// Methods
const loadSearchOptions = async () => {
  console.log('🔍 [No12] Loading search options...');
  
  try {
    const response = await bookService.getSearchOptions();
    console.log('✅ [No12] API Response:', response);
    
    // Kiểm tra cấu trúc response
    if (response && response.data) {
      bookOptions.value = response.data.books || [];
      userOptions.value = response.data.users || [];
      
      console.log('📚 [No12] Books loaded:', bookOptions.value.length);
      console.log('👥 [No12] Users loaded:', userOptions.value.length);
      
      // Nếu vẫn empty, log chi tiết
      if (bookOptions.value.length === 0) {
        console.warn('⚠️ [No12] No books in response:', response.data);
      }
      if (userOptions.value.length === 0) {
        console.warn('⚠️ [No12] No users in response:', response.data);
      }
    } else {
      console.error('❌ [No12] Invalid response structure:', response);
      error.value = 'Cấu trúc dữ liệu không hợp lệ';
    }
  } catch (err) {
    console.error('❌ [No12] Load Error:', err);
    error.value = 'Không thể tải dữ liệu form: ' + (err.message || 'Unknown error');
  }
};

const searchHistory = async () => {
  console.log('🔎 [No12] Search clicked with filters:', filters.value);
  
  // Validate: phải chọn ít nhất 1 điều kiện
  if (!filters.value.book_id && !filters.value.user_id) {
    error.value = 'Vui lòng chọn ít nhất Sách hoặc Người dùng';
    console.warn('⚠️ [No12] No filter selected');
    return;
  }

  loading.value = true;
  error.value = '';
  searched.value = true;

  try {
    const response = await bookService.searchBorrowHistory({
      ...filters.value,
      page: 1  // Reset về page 1 khi search mới
    });
    
    console.log('✅ [No12] Search Response:', response);
    
    results.value = response.data.items || [];
    pagination.value = response.data.pagination || {
      total: 0,
      total_pages: 1,
      current_page: 1,
      per_page: 10
    };
    
    console.log('📊 [No12] Results count:', results.value.length);
  } catch (err) {
    console.error('❌ [No12] Search Error:', err);
    error.value = err.message || 'Lỗi tìm kiếm';
    results.value = [];
  } finally {
    loading.value = false;
  }
};

const changePage = async (newPage) => {
  if (newPage < 1 || newPage > pagination.value.total_pages) {
    console.warn('⚠️ [No12] Invalid page:', newPage);
    return;
  }
  
  console.log('📄 [No12] Changing to page:', newPage);
  loading.value = true;
  
  try {
    const response = await bookService.searchBorrowHistory({
      ...filters.value,
      page: newPage
    });
    
    results.value = response.data.items || [];
    pagination.value = response.data.pagination;
  } catch (err) {
    console.error('❌ [No12] Page change error:', err);
    error.value = err.message || 'Lỗi tải trang';
  } finally {
    loading.value = false;
  }
};

const resetForm = () => {
  console.log('🔄 [No12] Resetting form');
  filters.value = {
    book_id: '',
    user_id: ''
  };
  results.value = [];
  error.value = '';
  searched.value = false;
  pagination.value = {
    total: 0,
    total_pages: 1,
    current_page: 1,
    per_page: 10
  };
};

const formatDate = (dateStr) => {
  if (!dateStr) return '-';
  const [year, month, day] = dateStr.split('-');
  return `${day}/${month}/${year}`;
};

// Lifecycle
onMounted(async () => {
  console.log('🚀 [No12] Component mounted');
  await loadSearchOptions();
  console.log('✅ [No12] Component ready');
});
</script>

<style scoped>
.book-history-container {
  padding: 20px;
  max-width: 1400px;
  margin: 0 auto;
}

/* DEBUG INFO */
.debug-info {
  background: #fff3cd;
  border: 2px solid #ffc107;
  padding: 15px;
  margin-bottom: 20px;
  border-radius: 4px;
  font-family: monospace;
  font-size: 13px;
}

.debug-info p {
  margin: 5px 0;
}

.page-header {
  margin-bottom: 30px;
}

.page-header h1 {
  font-size: 28px;
  color: #333;
  margin: 0;
}

/* SEARCH FORM */
.search-form {
  background: #f8f9fa;
  padding: 25px;
  border-radius: 8px;
  margin-bottom: 30px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  font-weight: 600;
  margin-bottom: 8px;
  color: #495057;
}

.form-control {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ced4da;
  border-radius: 4px;
  font-size: 14px;
  transition: border-color 0.15s;
  background: white;
}

.form-control:focus {
  outline: none;
  border-color: #4a90e2;
  box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.1);
}

.form-actions {
  display: flex;
  gap: 15px;
  justify-content: center;
}

.btn {
  padding: 10px 30px;
  border: none;
  border-radius: 4px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-primary {
  background: #4a90e2;
  color: white;
}

.btn-primary:hover {
  background: #3a7bc8;
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(74, 144, 226, 0.3);
}

.btn-secondary {
  background: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background: #5a6268;
}

/* RESULTS */
.results-section {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.results-header {
  margin-bottom: 15px;
  padding-bottom: 15px;
  border-bottom: 2px solid #e9ecef;
}

.results-header p {
  font-size: 16px;
  color: #495057;
  margin: 0;
}

.table-wrapper {
  overflow-x: auto;
}

.results-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

.results-table thead {
  background: #495057;
  color: white;
}

.results-table th {
  padding: 12px;
  text-align: left;
  font-weight: 600;
  white-space: nowrap;
}

.results-table td {
  padding: 12px;
  border-bottom: 1px solid #dee2e6;
  vertical-align: top;
}

.results-table tbody tr:hover {
  background: #f8f9fa;
}

.text-center {
  text-align: center;
}

.text-muted {
  color: #6c757d;
  font-size: 12px;
}

/* PAGINATION */
.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 15px;
  margin-top: 25px;
  padding-top: 20px;
  border-top: 1px solid #dee2e6;
}

.pagination .btn-sm {
  padding: 6px 15px;
  font-size: 14px;
  background: white;
  border: 1px solid #dee2e6;
  color: #495057;
}

.pagination .btn-sm:hover:not(:disabled) {
  background: #e9ecef;
  border-color: #adb5bd;
}

.pagination .btn-sm:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.page-info {
  font-size: 14px;
  color: #495057;
  min-width: 120px;
  text-align: center;
}

/* STATES */
.loading {
  text-align: center;
  padding: 60px 20px;
  color: #6c757d;
}

.spinner {
  width: 50px;
  height: 50px;
  margin: 0 auto 20px;
  border: 4px solid #f3f3f3;
  border-top: 4px solid #4a90e2;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.error-message {
  background: #f8d7da;
  color: #721c24;
  padding: 15px 20px;
  border-radius: 4px;
  border: 1px solid #f5c6cb;
  margin-bottom: 20px;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #6c757d;
  font-size: 16px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .form-row {
    grid-template-columns: 1fr;
  }
  
  .table-wrapper {
    overflow-x: scroll;
  }
  
  .results-table {
    min-width: 900px;
  }
}
</style>