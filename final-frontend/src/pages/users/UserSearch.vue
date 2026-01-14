<template>
  <div class="page">
    <div class="header-row">
      <HomeButton />
      <h2 class="title">Tìm kiếm người dùng</h2>
    </div>

    <div class="filters-wrap">
      <div class="filters">
        <div class="filter-row">
          <label class="filter-label">Thể loại</label>
          <select v-model="searchParams.type" class="filter-control">
            <option value="">Tất cả</option>
            <option value="1">Sinh viên</option>
            <option value="2">Giáo viên</option>
          </select>
        </div>

        <div class="filter-row">
          <label class="filter-label">Từ khóa</label>
          <input
            type="text"
            v-model="searchParams.keyword"
            placeholder="Nhập tên hoặc mô tả..."
            class="filter-control"
            @keyup.enter="handleSearch"
          />
        </div>

        <div class="filter-actions">
          <button
            @click="handleSearch"
            class="btn btn-primary"
            :disabled="loading"
          >
            {{ loading ? "Đang tải..." : "Tìm kiếm" }}
          </button>
        </div>
      </div>
    </div>

    <div class="found">
      Số người dùng tìm thấy: <b>{{ users.length }}</b>
    </div>

    <div class="panel">
      <table class="table">
        <thead>
          <tr>
            <th style="width: 60px">No</th>
            <th style="width: 120px">ID</th>
            <th style="width: 200px">Tên người dùng</th>
            <th style="width: 120px">Phân loại</th>
            <th>Mô tả chi tiết</th>
            <th style="width: 150px">Action</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="(user, index) in users" :key="user.id">
            <td class="center">{{ index + 1 }}</td>
            <td class="center">{{ user.identity_code }}</td>
            <td>{{ user.name }}</td>
            <td class="center">
              <span :class="user.type == 1 ? 'badge-info' : 'badge-warning'">
                {{ user.type == 1 ? "Sinh viên" : "Giáo viên" }}
              </span>
            </td>
            <td>{{ user.description }}</td>
            <td class="center">
              <div class="action-cell">
                <button class="btn-action" @click="openDeleteConfirm(user)">
                  Xoá
                </button>
                <button class="btn-action" @click="goToEdit(user.id)">
                  Sửa
                </button>
              </div>
            </td>
          </tr>

          <tr v-if="hasSearched && users.length === 0 && !loading">
            <td colspan="6" class="empty">Không tìm thấy kết quả</td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Delete Confirm Modal -->
    <div v-if="showDeleteConfirmModal" class="custom-modal-overlay">
      <div class="custom-modal-content">
        <h4>Xác nhận xóa</h4>
        <p>
          Bạn chắc chắn muốn xóa
          <strong>{{ deleteTarget?.name }}</strong>
          ?
        </p>

        <div class="modal-btn-row">
          <button @click="closeDeleteConfirm" :disabled="loadingDelete">
            Cancel
          </button>
          <button @click="confirmDelete" :disabled="loadingDelete">
            <span
              v-if="loadingDelete"
              class="spinner-border spinner-border-sm mr-2"
            ></span>
            OK
          </button>
        </div>
      </div>
    </div>

    <!-- Success Modal -->
    <div v-if="showSuccessModal" class="custom-modal-overlay">
      <div class="custom-modal-content">
        <div></div>
        <h4>Thành công!</h4>
        <p>Xóa người dùng thành công.</p>
        <button @click="closeModal">Đóng</button>
      </div>
    </div>
  </div>
</template>

<script>
import userService from "../../api/userService";
import HomeButton from "../../components/HomeButton.vue";

export default {
  name: "UserSearch",
  components: { HomeButton },
  data() {
    return {
      searchParams: {
        type: "",
        keyword: "",
      },
      users: [],
      loading: false,
      showSuccessModal: false,
      showDeleteConfirmModal: false,
      deleteTarget: null,
      loadingDelete: false,
      hasSearched: false,
    };
  },
  mounted() {
    // Tự động tải tất cả người dùng khi vào trang
    this.handleSearch();
  },
  methods: {
    async handleSearch() {
      this.loading = true;
      this.hasSearched = true;
      try {
        const res = await userService.searchUsers(this.searchParams);
        this.users = res?.data || [];
      } catch (err) {
        alert(err.message);
      } finally {
        this.loading = false;
      }
    },
    openDeleteConfirm(user) {
      this.deleteTarget = user;
      this.showDeleteConfirmModal = true;
    },
    closeDeleteConfirm() {
      this.showDeleteConfirmModal = false;
      this.deleteTarget = null;
      this.loadingDelete = false;
    },
    async confirmDelete() {
      if (!this.deleteTarget?.id) return;
      this.loadingDelete = true;
      try {
        await userService.deleteUser(this.deleteTarget.id);
        this.showDeleteConfirmModal = false;
        this.deleteTarget = null;
        this.handleSearch();
      } catch (err) {
        alert(err.message);
      } finally {
        this.loadingDelete = false;
      }
    },
    closeModal() {
      this.showSuccessModal = false;
    },
    goToEdit(id) {
      this.$router.push({ name: "UserEdit", params: { id } });
    },
  },
};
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

.badge-info {
  color: #000;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
}
.badge-warning {
  color: #000;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 12px;
}

.action-cell {
  display: flex;
  gap: 8px;
  justify-content: center;
}
.btn-action {
  padding: 6px 12px;
  border: 1px solid #3b6fb4;
  background: #3b6fb4;
  color: white;
  border-radius: 4px;
  cursor: pointer;
  font-size: 12px;
}
.btn-action:hover {
  background: #2d5580;
  color: white;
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
.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

/* Modals */
.custom-modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
}

.custom-modal-content {
  background: #fff;
  padding: 30px;
  border-radius: 16px;
  width: 90%;
  max-width: 350px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}

.modal-btn-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
</style>
