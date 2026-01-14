<template>
  <div class="page">
    <div class="header-row">
      <HomeButton />
      <h2 class="title">Quản Lý Mượn Trả</h2>
    </div>

    <!-- Form Search -->
    <div class="search-section">
      <div class="search-form">
        <div class="form-row">
          <label class="form-label">Tên Sách</label>
          <select
            v-model="selectedBookId"
            class="form-control"
            :disabled="loading"
          >
            <option value="">-- Tất cả --</option>
            <option v-for="book in books" :key="book.id" :value="book.id">
              {{ book.name }}
            </option>
          </select>
        </div>

        <div class="form-row">
          <label class="form-label">Người dùng</label>
          <select
            v-model="selectedUserId"
            class="form-control"
            :disabled="loading"
          >
            <option value="">-- Tất cả --</option>
            <option v-for="user in users" :key="user.id" :value="user.id">
              {{ user.name }}
            </option>
          </select>
        </div>

        <div class="form-actions">
          <button
            @click="handleReset"
            class="btn btn-reset"
            :disabled="loading"
          >
            Reset
          </button>
          <button
            @click="handleSearch"
            class="btn btn-search"
            :disabled="loading"
          >
            Tìm kiếm
          </button>
        </div>
      </div>
    </div>

    <!-- Result Count -->
    <div class="result-count">
      Số bản ghi tìm thấy: <strong>{{ transactions.length }}</strong>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="status-msg">Đang tải dữ liệu...</div>

    <!-- Error State -->
    <div v-else-if="error" class="error-msg">
      {{ error }}
    </div>

    <!-- Data Table -->
    <div v-else class="table-container">
      <table class="data-table">
        <thead>
          <tr>
            <th class="col-no">No</th>
            <th class="col-book">Tên sách</th>
            <th class="col-user">Người dùng</th>
            <th class="col-status">Tình trạng mượn</th>
            <th class="col-action">Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(item, index) in transactions" :key="item.id">
            <td class="text-center">{{ index + 1 }}</td>
            <td>{{ item.book_name }}</td>
            <td>{{ item.user_name }}</td>
            <td class="text-center">
              <span :class="getStatusClass(item.status)">
                {{ item.status }}
              </span>
            </td>
            <td class="text-center">
              <button
                v-if="canReturn(item.status)"
                @click="handleReturn(item.id, item.book_name)"
                class="btn-return"
              >
                Trả
              </button>
            </td>
          </tr>
          <tr v-if="transactions.length === 0">
            <td colspan="5" class="empty-msg">
              Không có dữ liệu giao dịch nào.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import { ledgerService } from "../../services/ledgerService";
import HomeButton from "../../components/HomeButton.vue";

export default {
  name: "LedgerList",
  components: { HomeButton },
  data() {
    return {
      books: [],
      users: [],
      transactions: [],
      selectedBookId: "",
      selectedUserId: "",
      loading: false,
      error: null,
    };
  },
  created() {
    this.fetchInitialData();
  },
  methods: {
    async fetchInitialData() {
      this.loading = true;
      this.error = null;
      try {
        const response = await ledgerService.getInitialData();
        if (response.status === 200) {
          this.books = response.data.books || [];
          this.users = response.data.users || [];
          // Load all transactions initially
          await this.handleSearch();
        } else {
          this.error = response.message || "Không thể tải dữ liệu.";
        }
      } catch (err) {
        this.error = "Lỗi kết nối Server. Vui lòng thử lại sau.";
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    async handleSearch() {
      this.loading = true;
      this.error = null;
      try {
        const params = {};

        if (this.selectedBookId) {
          params.book_id = this.selectedBookId;
        }

        if (this.selectedUserId) {
          params.user_id = this.selectedUserId;
        }

        const response = await ledgerService.searchTransactions(params);

        if (response.status === 200) {
          this.transactions = response.data || [];
        } else {
          this.error = response.message || "Không thể tìm kiếm.";
        }
      } catch (err) {
        this.error = "Lỗi kết nối Server. Vui lòng thử lại sau.";
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    handleReset() {
      this.selectedBookId = "";
      this.selectedUserId = "";
      this.handleSearch();
    },

    async handleReturn(transactionId, bookName) {
      if (!confirm(`Bạn có muốn trả sách "${bookName}" không?`)) {
        return;
      }

      try {
        const response = await ledgerService.returnBook(transactionId);

        if (response.status === 200) {
          alert("Trả sách thành công!");
          // Refresh data
          await this.handleSearch();
        } else {
          alert(response.message || "Có lỗi xảy ra khi trả sách.");
        }
      } catch (err) {
        alert("Lỗi kết nối Server. Vui lòng thử lại sau.");
        console.error(err);
      }
    },

    canReturn(status) {
      return status === "Đang mượn" || status === "Quá hạn";
    },

    getStatusClass(status) {
      if (status === "Đang mượn") return "badge-borrowing";
      if (status === "Quá hạn") return "badge-overdue";
      if (status === "Đã trả") return "badge-returned";
      return "";
    },
  },
};
</script>

<style scoped>
.page {
  padding: 30px;
  background: #ffffff;
  min-height: 100vh;
}

.header-row {
  display: flex;
  align-items: center;
  gap: 20px;
  margin-bottom: 25px;
}

.title {
  flex: 1;
  text-align: center;
  font-size: 24px;
  font-weight: 700;
  margin: 0;
  color: #1a1a1a;
}

/* Search Section */
.search-section {
  display: flex;
  justify-content: center;
  margin-bottom: 20px;
}

.search-form {
  width: 100%;
  max-width: 600px;
  display: grid;
  gap: 15px;
}

.form-row {
  display: grid;
  grid-template-columns: 140px 1fr;
  gap: 15px;
  align-items: center;
}

.form-label {
  text-align: right;
  font-weight: 600;
  font-size: 14px;
  color: #333;
}

.form-control {
  height: 40px;
  border: 1px solid #4a7ba7;
  border-radius: 4px;
  padding: 0 12px;
  font-size: 14px;
  background: #e8f0fe;
  color: #000;
}

.form-control:focus {
  outline: none;
  border-color: #3b6fb4;
  background: #fff;
}

.form-control:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.form-actions {
  display: flex;
  justify-content: center;
  gap: 15px;
  margin-top: 10px;
}

.btn {
  height: 42px;
  padding: 0 35px;
  border: none;
  border-radius: 6px;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.btn-reset {
  background: #4a7ba7;
  color: white;
}

.btn-reset:hover:not(:disabled) {
  background: #3b6491;
}

.btn-search {
  background: #4a7ba7;
  color: white;
}

.btn-search:hover:not(:disabled) {
  background: #3b6491;
}

/* Result Count */
.result-count {
  margin-bottom: 15px;
  font-size: 14px;
  color: #333;
  text-align: left;
}

.result-count strong {
  font-weight: 700;
  color: #000;
}

/* Status Messages */
.status-msg {
  text-align: center;
  padding: 30px;
  color: #666;
  font-style: italic;
}

.error-msg {
  text-align: center;
  padding: 20px;
  color: #d32f2f;
  font-weight: 600;
  background: #ffebee;
  border-radius: 6px;
}

/* Table */
.table-container {
  border: 1px solid #c4c4c4;
  border-radius: 4px;
  overflow: hidden;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

.data-table thead {
  background: #f5f5f5;
}

.data-table th {
  padding: 12px 15px;
  text-align: center;
  font-weight: 700;
  color: #1a1a1a;
  border: 1px solid #d0d0d0;
}

.data-table td {
  padding: 12px 15px;
  border: 1px solid #d0d0d0;
  vertical-align: middle;
}

.data-table tbody tr:hover {
  background: #f9f9f9;
}

.col-no {
  width: 70px;
}

.col-book {
  width: auto;
  min-width: 200px;
}

.col-user {
  width: auto;
  min-width: 150px;
}

.col-status {
  width: 150px;
}

.col-action {
  width: 120px;
}

.text-center {
  text-align: center;
}

/* Status Badges */
.badge-borrowing {
  display: inline-block;
  padding: 5px 12px;
  border-radius: 4px;
  font-size: 13px;
  font-weight: 600;
  background: #fff3cd;
  color: #856404;
}

.badge-overdue {
  display: inline-block;
  padding: 5px 12px;
  border-radius: 4px;
  font-size: 13px;
  font-weight: 600;
  background: #f8d7da;
  color: #721c24;
}

.badge-returned {
  display: inline-block;
  padding: 5px 12px;
  border-radius: 4px;
  font-size: 13px;
  font-weight: 600;
  background: #d4edda;
  color: #155724;
}

/* Return Button */
.btn-return {
  padding: 6px 18px;
  border: 1px solid #4a7ba7;
  background: #4a7ba7;
  color: white;
  border-radius: 4px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-return:hover {
  background: #3b6491;
  border-color: #3b6491;
}

/* Empty Message */
.empty-msg {
  text-align: center;
  padding: 30px;
  color: #999;
  font-style: italic;
}
</style>
