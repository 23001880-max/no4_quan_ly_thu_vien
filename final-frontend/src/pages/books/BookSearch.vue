<template>
  <div class="page">
    <div class="header-row">
      <HomeButton />
      <h2 class="title">Tìm kiếm sách</h2>
    </div>

    <div class="filters-wrap">
      <div class="filters">
        <div class="filter-row">
          <label class="filter-label">Thể loại</label>
          <select v-model="selectedCategory" class="filter-control">
            <option value="">-- Tất cả --</option>
            <option v-for="cat in categories" :key="cat.code" :value="cat.code">
              {{ cat.name }}
            </option>
          </select>
        </div>

        <div class="filter-row">
          <label class="filter-label">Từ khóa</label>
          <input
            type="text"
            v-model="searchKeyword"
            class="filter-control"
            placeholder="Tên sách, tác giả..."
            @keyup.enter="performSearch"
          />
        </div>

        <div class="filter-actions">
          <button @click="performSearch" class="btn btn-primary">
            {{ isLoading ? "Đang tải..." : "Tìm kiếm" }}
          </button>
        </div>
      </div>
    </div>

    <div class="found">
      Số bản ghi tìm thấy: <b>{{ pagination.total || books.length }}</b>
    </div>

    <div v-if="isLoading" class="status-msg">Đang tải dữ liệu...</div>
    <div v-else-if="error" class="error">{{ error }}</div>

    <div v-else class="panel">
      <table class="table">
        <thead>
          <tr>
            <th style="width: 60px">STT</th>
            <th>Tên sách</th>
            <th style="width: 140px">Thể loại</th>
            <th style="width: 80px">Số lượng</th>
            <th style="width: 200px">Tác giả</th>
            <th style="width: 150px">Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(book, index) in books" :key="book.id">
            <td class="center">
              {{
                (pagination.currentPage - 1) * pagination.perPage + index + 1
              }}
            </td>
            <td class="book-name">{{ book.name }}</td>
            <td class="center">{{ getCategoryName(book.category) }}</td>
            <td class="center">{{ book.quantity }}</td>
            <td>{{ book.author }}</td>
            <td class="center actions">
              <button
                :class="['btn-edit', { disabled: isBookBorrowed(book.id) }]"
                @click="handleEdit(book.id, book.name)"
                :disabled="isBookBorrowed(book.id)"
                :title="
                  isBookBorrowed(book.id)
                    ? 'Không thể sửa khi sách đang được mượn'
                    : 'Sửa sách'
                "
              >
                Sửa
              </button>
              <button
                :class="['btn-delete', { disabled: isBookBorrowed(book.id) }]"
                @click="handleDelete(book.id, book.name)"
                :disabled="isBookBorrowed(book.id)"
                :title="
                  isBookBorrowed(book.id)
                    ? 'Không thể xóa khi sách đang được mượn'
                    : 'Xóa sách'
                "
              >
                Xóa
              </button>
            </td>
          </tr>

          <tr v-if="!isLoading && books.length === 0 && hasSearched">
            <td colspan="6" class="empty">Không tìm thấy kết quả</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Phân trang -->
    <div v-if="pagination.totalPages > 1" class="pagination">
      <button
        @click="changePage(pagination.currentPage - 1)"
        :disabled="pagination.currentPage === 1"
        class="btn btn-secondary"
      >
        Trình trước
      </button>
      <span class="page-info"
        >Trang {{ pagination.currentPage }} / {{ pagination.totalPages }}</span
      >
      <button
        @click="changePage(pagination.currentPage + 1)"
        :disabled="pagination.currentPage === pagination.totalPages"
        class="btn btn-secondary"
      >
        Trang sau
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import bookService from "../../api/bookService";
import HomeButton from "../../components/HomeButton.vue";

const searchKeyword = ref("");
const selectedCategory = ref("");
const books = ref([]);
const isLoading = ref(false);
const error = ref(null);
const hasSearched = ref(false);
const borrowedBooks = ref(new Set()); // Lưu danh sách ID sách đang được mượn

// Đồng bộ danh sách thể loại với No4 (Master Data)
const categories = [
  { code: "KHTN", name: "Khoa học" },
  { code: "VH", name: "Tiểu thuyết" },
  { code: "MANGA", name: "Manga" },
  { code: "SGK", name: "Sách giáo khoa" },
];

const pagination = reactive({
  currentPage: 1,
  perPage: 8,
  total: 0,
  totalPages: 1,
});

const getCategoryName = (code) => {
  const cat = categories.find((c) => c.code === code);
  return cat ? cat.name : code;
};

const isBookBorrowed = (bookId) => {
  return borrowedBooks.value.has(bookId);
};

const checkBorrowedBooks = async () => {
  try {
    // Gọi API để lấy danh sách sách đang được mượn
    const response = await bookService.getBorrowedBooks();
    if (response.status === 200) {
      borrowedBooks.value = new Set(response.data.borrowedBookIds || []);
    }
  } catch (err) {
    console.error("Lỗi khi kiểm tra sách đang mượn:", err);
  }
};

const fetchBooks = async () => {
  isLoading.value = true;
  hasSearched.value = true;
  error.value = null;
  try {
    const response = await bookService.searchBooks({
      keyword: searchKeyword.value,
      category: selectedCategory.value,
      page: pagination.currentPage,
    });

    // Khớp với cấu trúc { status, data: { books, pagination } } từ Backend của bạn
    if (response.status === 200) {
      books.value = response.data.books;
      pagination.total = response.data.pagination.total;
      pagination.totalPages = response.data.pagination.total_pages;

      // Kiểm tra sách đang được mượn
      await checkBorrowedBooks();
    }
  } catch (err) {
    error.value = "Không thể lấy danh sách sách.";
  } finally {
    isLoading.value = false;
  }
};

const performSearch = () => {
  pagination.currentPage = 1;
  fetchBooks();
};

const changePage = (page) => {
  pagination.currentPage = page;
  fetchBooks();
};

const handleEdit = (id, name) => {
  if (isBookBorrowed(id)) {
    alert(`Không thể sửa sách "${name}" vì đang có người mượn.`);
    return;
  }
  // Chuyển hướng đến trang edit
  window.location.href = `/books/edit/${id}`;
};

const handleDelete = async (id, name) => {
  if (isBookBorrowed(id)) {
    alert(`Không thể xóa sách "${name}" vì đang có người mượn.`);
    return;
  }

  if (confirm(`Bạn có chắc chắn muốn xóa cuốn sách "${name}" không?`)) {
    try {
      const response = await bookService.deleteBook(id);
      if (response.status === 200) {
        alert("Xóa sách thành công!");
        // Refresh danh sách
        fetchBooks();
      } else {
        alert(response.message || "Có lỗi xảy ra khi xóa sách.");
      }
    } catch (error) {
      console.error("Lỗi khi xóa sách:", error);
      alert("Có lỗi xảy ra. Vui lòng thử lại.");
    }
  }
};

// Tự động tải tất cả sách khi vào trang
onMounted(() => {
  fetchBooks();
});
</script>

<style scoped>
.page {
  padding: 28px;
  background: #ffffff;
  min-height: 100vh;
  color: #111;
}
.header-row {
  display: flex;
  align-items: center;
  gap: 20px;
  margin-bottom: 20px;
}
.title {
  flex: 1;
  text-align: center;
  margin: 0;
  font-weight: 700;
}

.filters-wrap {
  display: flex;
  justify-content: center;
  margin-bottom: 14px;
}
.filters {
  width: 480px;
  display: grid;
  gap: 12px;
}
.filter-row {
  display: grid;
  grid-template-columns: 120px 1fr;
  gap: 10px;
  align-items: center;
}
.filter-label {
  text-align: right;
  font-weight: 600;
}

.filter-control {
  height: 36px;
  border: 1px solid #c9c9c9;
  background: #e8f0fe;
  border-radius: 1px;
  padding: 0 10px;
  color: #000;
}
.filter-control option[value=""] {
  color: #000;
}

.filter-actions {
  display: flex;
  justify-content: center;
  gap: 18px;
  margin-top: 4px;
}

.found {
  text-align: left;
  margin: 8px 0 10px;
  font-size: 14px;
}

.status-msg {
  text-align: center;
  padding: 20px;
  color: #666;
  font-style: italic;
}

.panel {
  background: #fff;
  border: 1px solid #d0d0d0;
}
.table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}
.table th,
.table td {
  border: 1px solid #bdbdbd;
  padding: 10px;
  vertical-align: top;
}
.table th {
  text-align: center;
  font-weight: 700;
  background: #fff;
}

.center {
  text-align: center;
}
.book-name {
  font-weight: 600;
  color: #4285f4;
}
.empty {
  text-align: center;
  padding: 14px;
  color: #666;
}

.actions {
  display: flex;
  gap: 8px;
  justify-content: center;
}
.btn-edit {
  padding: 6px 12px;
  border: 1px solid #3b6fb4;
  background: #3b6fb4;
  color: white;
  border-radius: 4px;
  cursor: pointer;
  font-size: 12px;
  text-decoration: none;
}
.btn-edit:hover:not(.disabled) {
  background: #2d5580;
  color: white;
}
.btn-edit.disabled {
  background: #cccccc;
  border-color: #cccccc;
  color: #666666;
  cursor: not-allowed;
}
.btn-delete {
  padding: 6px 12px;
  border: 1px solid #3b6fb4;
  background: #3b6fb4;
  color: white;
  border-radius: 4px;
  cursor: pointer;
  font-size: 12px;
}
.btn-delete:hover:not(.disabled) {
  background: #2d5580;
  color: white;
}
.btn-delete.disabled {
  background: #cccccc;
  border-color: #cccccc;
  color: #666666;
  cursor: not-allowed;
}

.btn {
  border: none;
  border-radius: 6px;
  padding: 12px 34px;
  font-weight: 700;
  cursor: pointer;
}
.btn-primary {
  background: #3b6fb4;
  color: #fff;
}
.btn-secondary {
  background: #4b79b9;
  color: #fff;
}
.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.pagination {
  margin-top: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 20px;
}
.page-info {
  font-weight: 600;
}

.error {
  margin-top: 14px;
  color: #b00020;
  text-align: center;
  font-weight: 700;
}
</style>
