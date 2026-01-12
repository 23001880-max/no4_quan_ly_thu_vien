<template>
  <div class="ledger-container">
    <div class="search-box-wrapper">
      <div class="search-grid">
        <!-- Hàng 1 -->
        <div class="filter-item">
          <label>Sách</label>
          <select v-model="filters.book_id" class="form-control">
            <option value="">Tất cả</option>
            <option v-for="b in bookList" :key="b.id" :value="b.id">
              {{ b.name }}
            </option>
          </select>
        </div>
        <div class="filter-item">
          <label>Người dùng</label>
          <select v-model="filters.user_id" class="form-control">
            <option value="">Tất cả</option>
            <option v-for="u in userList" :key="u.id" :value="u.id">
              {{ u.name }}
            </option>
          </select>
        </div>
        <!-- Hàng 2 -->
        <div class="filter-item">
          <label>Tình trạng mượn</label>
          <select v-model="filters.status" class="form-control">
            <option value="">Tất cả</option>
            <option value="Đang mượn">Đang mượn</option>
            <option value="Quá hạn">Quá hạn</option>
            <option value="Đã trả">Đã trả</option>
          </select>
        </div>
        <div class="filter-item">
          <label>Số ngày quá hạn</label>
          <select
            v-model="filters.overdue_level"
            class="form-control"
            :disabled="filters.status === 'Đã trả'"
          >
            <option value="">Tất cả</option>
            <option value="Dưới 1 ngày">Dưới 1 ngày</option>
            <option value="Từ 2 - 5 ngày">Từ 2 - 5 ngày</option>
            <option value="Từ 6 - 10 ngày">Từ 6 - 10 ngày</option>
            <option value="Trên 10 ngày">Trên 10 ngày</option>
          </select>
        </div>
      </div>

      <div class="button-group">
        <button @click="handleReset" class="btn btn-reset">Reset</button>
        <button @click="handleSearch(1)" class="btn btn-search">
          Tìm kiếm
        </button>
      </div>
    </div>

    <div class="result-summary">
      Số bản ghi tìm thấy: <strong>{{ pagination.total }}</strong>
    </div>

    <div class="table-responsive">
      <table class="ledger-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Tên sách</th>
            <th>Người dùng</th>
            <th>Tình trạng mượn</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in transactions" :key="item.id">
            <td>{{ (pagination.current_page - 1) * 8 + index + 1 }}</td>
            <td class="text-blue">{{ item.book_name }}</td>
            <td>{{ item.user_name }}</td>
            <td>
              <span :class="getStatusClass(item.current_status)">
                {{ item.current_status }}
                <span v-if="item.current_status === 'Quá hạn'">
                  ({{ item.overdue_days }} ngày)
                </span>
              </span>
            </td>
          </tr>
          <tr v-if="transactions.length === 0">
            <td colspan="4" class="no-data">Không tìm thấy kết quả nào</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Phân trang -->
    <div v-if="pagination.total_pages > 1" class="pagination-wrapper">
      <button
        @click="changePage(pagination.current_page - 1)"
        :disabled="pagination.current_page === 1"
      >
        Trước
      </button>
      <span class="page-info"
        >Trang {{ pagination.current_page }} /
        {{ pagination.total_pages }}</span
      >
      <button
        @click="changePage(pagination.current_page + 1)"
        :disabled="pagination.current_page === pagination.total_pages"
      >
        Sau
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from "vue";
import ledgerService from "../../api/ledgerService";

const bookList = ref([]);
const userList = ref([]);
const transactions = ref([]);
const isLoading = ref(false);

const filters = reactive({
  book_id: "",
  user_id: "",
  status: "",
  overdue_level: "",
});

const pagination = reactive({
  total: 0,
  total_pages: 1,
  current_page: 1,
});

// 1. Load dữ liệu khởi tạo (Sách & Người dùng)
const loadInitial = async () => {
  try {
    const res = await ledgerService.getInitialData();
    bookList.value = res.data.books;
    userList.value = res.data.users;
  } catch (err) {
    console.error(err.message);
  }
};

// 2. Hàm tìm kiếm
const handleSearch = async (page = 1) => {
  isLoading.value = true;
  try {
    const res = await ledgerService.searchAdvanced({ ...filters, page });
    transactions.value = res.data.items;
    pagination.total = res.data.pagination.total;
    pagination.total_pages = res.data.pagination.total_pages;
    pagination.current_page = res.data.pagination.current_page;
  } catch (err) {
    alert(err.message);
  } finally {
    isLoading.value = false;
  }
};

// 3. Reset form
const handleReset = () => {
  Object.keys(filters).forEach((key) => (filters[key] = ""));
  handleSearch(1);
};

// 4. Chuyển trang
const changePage = (p) => {
  if (p > 0 && p <= pagination.total_pages) handleSearch(p);
};

// 5. Màu sắc trạng thái
const getStatusClass = (status) => {
  if (status === "Đã trả") return "status-returned";
  if (status === "Quá hạn") return "status-overdue";
  return "status-borrowing";
};

onMounted(() => {
  loadInitial();
  handleSearch(1); // Mặc định hiển thị tất cả khi vào trang
});
</script>

<style scoped>
.ledger-container {
  max-width: 1000px;
  margin: 20px auto;
  padding: 20px;
  font-family: sans-serif;
}
.search-box-wrapper {
  background: #f0f2f5;
  padding: 25px;
  border-radius: 8px;
  border: 1px solid #dcdfe6;
  margin-bottom: 20px;
}
.search-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px 40px;
}
.filter-item {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.filter-item label {
  font-weight: bold;
  color: #606266;
}
.form-control {
  padding: 10px;
  border: 1px solid #dcdfe6;
  border-radius: 4px;
}
.button-group {
  margin-top: 30px;
  display: flex;
  justify-content: center;
  gap: 20px;
}
.btn {
  padding: 12px 40px;
  border-radius: 4px;
  cursor: pointer;
  border: none;
  font-weight: bold;
  font-size: 16px;
}
.btn-search {
  background: #4a7bb7;
  color: white;
}
.btn-reset {
  background: #909399;
  color: white;
}

.result-summary {
  margin: 20px 0;
  font-size: 16px;
}
.ledger-table {
  width: 100%;
  border-collapse: collapse;
  background: white;
}
.ledger-table th {
  background: #4a7bb7;
  color: white;
  padding: 12px;
  text-align: left;
}
.ledger-table td {
  padding: 12px;
  border-bottom: 1px solid #ebeef5;
}
.text-blue {
  color: #409eff;
  font-weight: 500;
}
.no-data {
  text-align: center;
  padding: 30px;
  color: #999;
}

/* Trạng thái */
.status-returned {
  color: #67c23a;
} /* Xanh lá */
.status-overdue {
  color: #f56c6c;
  font-weight: bold;
} /* Đỏ */
.status-borrowing {
  color: #409eff;
} /* Xanh dương */

.pagination-wrapper {
  margin-top: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 15px;
}
.pagination-wrapper button {
  padding: 8px 15px;
  cursor: pointer;
}
</style>
