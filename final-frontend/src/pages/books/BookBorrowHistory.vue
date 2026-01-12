<template>
  <div class="book-history-container">
    <!-- Header với thông tin sách -->
    <div class="book-info-card" v-if="bookInfo">
      <img :src="getImageUrl(bookInfo.avatar)" alt="Book cover" />
      <div class="info">
        <h2>{{ bookInfo.name }}</h2>
        <p>Tác giả: {{ bookInfo.author }}</p>
        <p>Thể loại: {{ bookInfo.category }}</p>
        <p>Tổng lần mượn: {{ pagination.total }}</p>
      </div>
    </div>

    <!-- Bảng lịch sử -->
    <div class="history-table">
      <table>
        <thead>
          <tr>
            <th>STT</th>
            <th>Người mượn</th>
            <th>Loại</th>
            <th>Ngày mượn</th>
            <th>Hẹn trả</th>
            <th>Trả thực tế</th>
            <th>Trạng thái</th>
            <th>Quá hạn</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in historyList" :key="item.id">
            <td>{{ (pagination.current_page - 1) * 10 + index + 1 }}</td>
            <td>
              <strong>{{ item.user_name }}</strong><br />
              <small>{{ item.user_code }}</small>
            </td>
            <td>
              <span :class="['badge', item.user_type == 1 ? 'student' : 'teacher']">
                {{ item.user_type == 1 ? 'SV' : 'GV' }}
              </span>
            </td>
            <td>{{ formatDate(item.borrowed_date) }}</td>
            <td>{{ formatDate(item.return_plan_date) }}</td>
            <td>
              {{ item.return_actual_date ? formatDate(item.return_actual_date) : '-' }}
            </td>
            <td>
              <span :class="['status-badge', getStatusClass(item.current_status)]">
                {{ item.current_status }}
              </span>
            </td>
            <td>
              <span v-if="item.overdue_days > 0" class="overdue">
                {{ item.overdue_days }} ngày
              </span>
              <span v-else>-</span>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="pagination" v-if="pagination.total_pages > 1">
      <button @click="changePage(page - 1)" :disabled="page === 1">Trước</button>
      <span>Trang {{ page }} / {{ pagination.total_pages }}</span>
      <button @click="changePage(page + 1)" :disabled="page === pagination.total_pages">
        Sau
      </button>
    </div>

    <!-- Loading & Error states -->
    <div v-if="loading" class="loading">Đang tải...</div>
    <div v-if="error" class="error">{{ error }}</div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import bookService from '../../api/bookService';

const route = useRoute();

// ✅ SỬA: Lấy book_id từ query thay vì params
const bookId = ref(route.query.book_id || null);

const bookInfo = ref(null);
const historyList = ref([]);
const pagination = ref({ total: 0, total_pages: 1, current_page: 1 });
const page = ref(1);
const loading = ref(false);
const error = ref('');

const fetchHistory = async () => {
  // ✅ Kiểm tra book_id từ query
  if (!bookId.value) {
    error.value = 'Thiếu ID sách trong URL';
    return;
  }

  loading.value = true;
  error.value = '';
  
  try {
    const response = await bookService.getBookHistory(bookId.value, page.value);
    historyList.value = response.data.items;
    bookInfo.value = response.data.book_info;
    pagination.value = response.data.pagination;
  } catch (err) {
    error.value = err.message || 'Lỗi tải dữ liệu';
  } finally {
    loading.value = false;
  }
};

const changePage = (newPage) => {
  page.value = newPage;
  fetchHistory();
};

// ✅ Watch query changes (khi user đổi book_id trong URL)
watch(() => route.query.book_id, (newId) => {
  if (newId) {
    bookId.value = newId;
    page.value = 1;
    fetchHistory();
  }
});

const formatDate = (date) => {
  if (!date) return '-';
  return new Date(date).toLocaleDateString('vi-VN');
};

const getStatusClass = (status) => {
  const map = {
    'Đã trả': 'returned',
    'Đang mượn': 'borrowing',
    'Quá hạn': 'overdue'
  };
  return map[status] || '';
};

const getImageUrl = (avatar) => {
  const baseUrl = import.meta.env.VITE_API_BASE_URL;
  return avatar 
    ? `${baseUrl}/web/image/avatar/${avatar}` 
    : '/default-book.png';
};

onMounted(() => {
  fetchHistory();
});
</script>

<style scoped>
/* Clean, professional styling */
.book-history-container {
  padding: 20px;
  max-width: 1200px;
  margin: 0 auto;
}

.book-info-card {
  display: flex;
  gap: 20px;
  background: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 30px;
}

.book-info-card img {
  width: 120px;
  height: 160px;
  object-fit: cover;
  border-radius: 4px;
}

.history-table table {
  width: 100%;
  border-collapse: collapse;
  background: white;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.history-table th {
  background: #495057;
  color: white;
  padding: 12px;
  text-align: left;
  font-weight: 600;
}

.history-table td {
  padding: 12px;
  border-bottom: 1px solid #dee2e6;
}

.badge {
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
  font-weight: 600;
}

.badge.student { background: #17a2b8; color: white; }
.badge.teacher { background: #28a745; color: white; }

.status-badge {
  padding: 6px 12px;
  border-radius: 4px;
  font-weight: 600;
}

.status-badge.returned { background: #d4edda; color: #155724; }
.status-badge.borrowing { background: #d1ecf1; color: #0c5460; }
.status-badge.overdue { background: #f8d7da; color: #721c24; }

.overdue {
  color: #dc3545;
  font-weight: 600;
}

.pagination {
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 15px;
  margin-top: 20px;
}

.pagination button {
  padding: 8px 16px;
  border: 1px solid #dee2e6;
  background: white;
  cursor: pointer;
  border-radius: 4px;
}

.pagination button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
</style>