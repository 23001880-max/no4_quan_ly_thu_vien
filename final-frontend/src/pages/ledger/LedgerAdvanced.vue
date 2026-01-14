<template>
  <div class="ledger-container">
    <div class="header-row">
      <HomeButton />
      <h2 class="title">Sổ cái nâng cao</h2>
    </div>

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

    <div class="found">
      Số bản ghi tìm thấy: <b>{{ pagination.total }}</b>
    </div>

    <div class="panel">
      <table class="table">
        <thead>
          <tr>
            <th style="width: 60px">No</th>
            <th style="width: 200px">Tên sách</th>
            <th style="width: 180px">Người dùng</th>
            <th style="width: 200px">Tình trạng mượn</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in transactions" :key="item.id">
            <td class="center">
              {{ (pagination.current_page - 1) * 8 + index + 1 }}
            </td>
            <td>{{ item.book_name }}</td>
            <td class="center">{{ item.user_name }}</td>
            <td class="center">
              <span :class="getStatusClass(item.current_status)">
                {{ item.current_status }}
                <span v-if="item.current_status === 'Quá hạn'">
                  ({{ item.overdue_days }} ngày)
                </span>
              </span>
            </td>
          </tr>
          <tr v-if="transactions.length === 0">
            <td colspan="4" class="empty">Không tìm thấy kết quả</td>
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
import HomeButton from "../../components/HomeButton.vue";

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
  flex-direction: row;
  align-items: center;
  gap: 10px;
}
.filter-item label {
  font-weight: bold;
  color: #606266;
  min-width: 140px;
  text-align: left;
}
.form-control {
  flex: 1;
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
  background: #4b79b9;
  color: white;
}

.found {
  text-align: left;
  margin: 8px 0 10px;
  font-size: 14px;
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
.empty {
  text-align: center;
  padding: 14px;
  color: #666;
}

/* Trạng thái */
.status-returned {
  color: #67c23a;
} /* Xanh lá */
.status-overdue {
  color: #f56c6c;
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
