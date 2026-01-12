<template>
  <div class="container mt-4">
    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">📜 Quản Lý Mượn Trả (No9)</h4>
        <button class="btn btn-light btn-sm" @click="fetchData">🔄 Làm mới</button>
      </div>
      <div class="card-body">
        <!-- Loading State -->
        <div v-if="loading" class="text-center py-4">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 text-muted">Đang tải dữ liệu...</p>
        </div>

        <!-- Error State -->
        <div v-if="error" class="alert alert-danger" role="alert">
          {{ error }}
        </div>

        <!-- Data Table -->
        <div v-if="!loading && !error" class="table-responsive">
          <table class="table table-hover table-bordered align-middle">
            <thead class="table-light">
              <tr>
                <th scope="col" class="text-center">#ID</th>
                <th scope="col">Người Mượn</th>
                <th scope="col">Tên Sách</th>
                <th scope="col" class="text-center">Ngày Mượn</th>
                <th scope="col" class="text-center">Hẹn Trả</th>
                <th scope="col" class="text-center">Thực Tế</th>
                <th scope="col" class="text-center">Trạng Thái</th>
                <th scope="col">Ghi Chú</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in transactions" :key="item.id">
                <td class="text-center fw-bold">{{ item.id }}</td>
                <td>{{ item.user_name }}</td>
                <td>{{ item.book_name }}</td>
                <td class="text-center">{{ formatDate(item.borrowed_date) }}</td>
                <td class="text-center">{{ formatDate(item.return_plan_date) }}</td>
                <td class="text-center">
                  <span v-if="item.return_actual_date">{{ formatDate(item.return_actual_date) }}</span>
                  <span v-else class="text-muted small">--</span>
                </td>
                <td class="text-center">
                  <span :class="getStatusClass(item.status)">{{ item.status }}</span>
                </td>
                <td class="small text-muted">{{ item.description }}</td>
              </tr>
              <tr v-if="transactions.length === 0">
                <td colspan="8" class="text-center py-4 text-muted">
                  Không có dữ liệu giao dịch nào.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ledgerService } from "../../services/ledgerService";

export default {
  name: "LedgerList",
  data() {
    return {
      transactions: [],
      loading: false,
      error: null,
    };
  },
  created() {
    this.fetchData();
  },
  methods: {
    async fetchData() {
      this.loading = true;
      this.error = null;
      try {
        const response = await ledgerService.getLedgerList();
        if (response.status === 200) {
          this.transactions = response.data;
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
    formatDate(dateString) {
      if (!dateString) return "";
      // Convert YYYY-MM-DD to DD/MM/YYYY
      const [year, month, day] = dateString.split("-");
      return `${day}/${month}/${year}`;
    },
    getStatusClass(status) {
      if (status === "Đã trả") return "badge bg-success";
      if (status === "Quá hạn") return "badge bg-danger";
      return "badge bg-warning text-dark"; // Đang mượn
    },
  },
};
</script>

<style scoped>
/* Custom styles if needed */
.table th {
  font-weight: 600;
  white-space: nowrap;
}
</style>
