<template>
  <div class="book-search-container">
    <div class="search-header">
      <div class="header-content">
        <h1>Quản lý sách</h1>
        <button @click="goToHome" class="btn btn-secondary home-btn">
          Trang chủ
        </button>
      </div>
      <div class="search-controls">
        <div class="filters">
          <div class="form-group">
            <label>Thể loại</label>
            <select v-model="selectedCategory" class="form-control">
              <option value="">Tất cả</option>
              <option
                v-for="cat in categories"
                :key="cat.code"
                :value="cat.code"
              >
                {{ cat.name }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Từ khóa</label>
            <input
              type="text"
              v-model="searchKeyword"
              class="form-control"
              placeholder="Tên sách, tác giả..."
              @keyup.enter="performSearch"
            />
          </div>

          <div class="button-group">
            <button @click="performSearch" class="btn btn-primary">
              Tìm kiếm
            </button>
            <button @click="resetFilters" class="btn btn-secondary">
              Đặt lại
            </button>
            <button @click="goToCategories" class="btn btn-info">
              Quản lý thể loại
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-if="isLoading" class="status-msg">Đang tải dữ liệu...</div>
    <div v-else-if="error" class="error-msg">{{ error }}</div>

    <div v-else class="results-section">
      <div class="summary">
        Tìm thấy <strong>{{ pagination.total }}</strong> kết quả
      </div>

      <div class="table-responsive">
        <table class="main-table">
          <thead>
            <tr>
              <th>STT</th>
              <th>Tên sách</th>
              <th>Thể loại</th>
              <th>Số lượng</th>
              <th>Tác giả</th>
              <th width="150">Thao tác</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(book, index) in books" :key="book.id">
              <td>
                {{
                  (pagination.currentPage - 1) * pagination.perPage + index + 1
                }}
              </td>
              <td class="book-name">{{ book.name }}</td>
              <td>{{ getCategoryName(book.category) }}</td>
              <td>{{ book.quantity }}</td>
              <td>{{ book.author }}</td>
              <td class="actions">
                <!-- Sửa link theo đúng chuẩn /books/edit/:id -->
                <router-link :to="`/books/edit/${book.id}`" class="btn-edit"
                  >Sửa</router-link
                >
                <button
                  @click="handleDelete(book.id, book.name)"
                  class="btn-delete"
                >
                  Xóa
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Phân trang -->
      <div v-if="pagination.totalPages > 1" class="pagination">
        <button
          @click="changePage(pagination.currentPage - 1)"
          :disabled="pagination.currentPage === 1"
        >
          Trình trước
        </button>
        <span
          >Trang {{ pagination.currentPage }} /
          {{ pagination.totalPages }}</span
        >
        <button
          @click="changePage(pagination.currentPage + 1)"
          :disabled="pagination.currentPage === pagination.totalPages"
        >
          Trang sau
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import { useRouter } from "vue-router";
import bookService from "../../api/bookService";
import categoryService from "../../api/categoryService";

const router = useRouter();

const searchKeyword = ref("");
const selectedCategory = ref("");
const books = ref([]);
const categories = ref([]);
const isLoading = ref(false);
const error = ref(null);

const pagination = reactive({
  currentPage: 1,
  perPage: 8,
  total: 0,
  totalPages: 1,
});

const getCategoryName = (code) => {
  const cat = categories.value.find((c) => c.code === code);
  return cat ? cat.name : code;
};

const fetchBooks = async () => {
  isLoading.value = true;
  error.value = null;
  try {
    const response = await bookService.searchBooks({
      keyword: searchKeyword.value,
      category: selectedCategory.value,
      page: pagination.currentPage,
    });

    if (response.status === 200) {
      books.value = response.data.books;
      pagination.total = response.data.pagination.total;
      pagination.totalPages = response.data.pagination.total_pages;
    }
  } catch (err) {
    error.value = "Không thể lấy danh sách sách.";
  } finally {
    isLoading.value = false;
  }
};

const loadCategories = async () => {
  try {
    const response = await categoryService.getCategories();
    if (response.status === 200) {
      categories.value = response.data || [];
    }
  } catch (err) {
    console.error("Lỗi khi tải danh sách thể loại:", err);
    categories.value = [
      { code: "KHTN", name: "Khoa học" },
      { code: "VH", name: "Tiểu thuyết" },
      { code: "MANGA", name: "Manga" },
      { code: "SGK", name: "Sách giáo khoa" },
    ];
  }
};

const performSearch = () => {
  pagination.currentPage = 1;
  fetchBooks();
};

const resetFilters = () => {
  searchKeyword.value = "";
  selectedCategory.value = "";
  performSearch();
};

const changePage = (page) => {
  pagination.currentPage = page;
  fetchBooks();
};

const handleDelete = async (id, name) => {
  if (confirm(`Bạn có chắc chắn muốn xóa cuốn sách "${name}" không?`)) {
    // Tạm thời log ra, bạn có thể viết hàm xóa vào bookService sau
    console.log("Xóa sách ID:", id);
    alert("Chức năng xóa sẽ được cập nhật ở No12");
  }
};

const goToCategories = () => {
  router.push('/books/categories');
};

const goToHome = () => {
  router.push('/');
};

onMounted(async () => {
  await loadCategories();
  await fetchBooks();
});
</script>

<style scoped>
.book-search-container {
  padding: 30px;
  max-width: 1100px;
  margin: 0 auto;
}
.search-header {
  background: #f8f9fa;
  padding: 20px;
  border-radius: 8px;
  margin-bottom: 30px;
  border: 1px solid #ddd;
}

.header-content {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
}

.home-btn {
  font-size: 14px;
  padding: 8px 16px;
}
.filters {
  display: flex;
  gap: 20px;
  align-items: flex-end;
  margin-top: 15px;
}
.form-group {
  display: flex;
  flex-direction: column;
  gap: 5px;
}
.form-control {
  padding: 8px 12px;
  border: 1px solid #ccc;
  border-radius: 4px;
}
.btn {
  padding: 8px 20px;
  cursor: pointer;
  border: none;
  border-radius: 4px;
}
.btn-primary {
  background: #4285f4;
  color: white;
}
.btn-secondary {
  background: #757575;
  color: white;
}

.main-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
}
.main-table th {
  background: #4a7bb7;
  color: white;
  padding: 12px;
  text-align: left;
}
.main-table td {
  padding: 12px;
  border-bottom: 1px solid #eee;
}
.book-name {
  font-weight: bold;
  color: #4285f4;
}

.actions {
  display: flex;
  gap: 10px;
}
.btn-edit {
  color: #f39c12;
  text-decoration: none;
  font-weight: 500;
}
.btn-delete {
  color: #d32f2f;
  background: none;
  border: none;
  cursor: pointer;
  font-weight: 500;
}

.pagination {
  margin-top: 30px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
}
</style>
