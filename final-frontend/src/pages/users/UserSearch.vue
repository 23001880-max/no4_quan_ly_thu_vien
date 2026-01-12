<template>
  <div class="user-search-page container-fluid">

    <div class="search-strip">
      <div class="style-form">

        <div class="search-row">
          <label class="search-label">Phân loại</label>
          <div class="search-control">
            <select v-model="searchParams.type">
              <option value="">Tất cả</option>
              <option value="1">Sinh viên</option>
              <option value="2">Giáo viên</option>
            </select>
          </div>
        </div>

        <div class="search-row">
          <label class="search-label">Từ khóa</label>
          <div class="search-control">
            <input
              type="text"
              v-model="searchParams.keyword"
              placeholder="Nhập tên hoặc mô tả..."
              @keyup.enter="handleSearch"
            />
          </div>
        </div>

        <div class="search-btn-wrap">
          <button
            class="search-btn-pill"
            @click="handleSearch"
            :disabled="loading"
          >
            <span
              v-if="loading"
              class="spinner-border spinner-border-sm mr-2"
            ></span>
            Tìm kiếm
          </button>
        </div>

      </div>
    </div>

    <div class="result-outside">

      <p class="font-weight-bold text-success mb-3 text-center">
        <i class="fa fa-list-ul mr-1"></i>
        Số người dùng tìm thấy: {{ users.length }}
      </p>

      <div class="table-responsive">
        <table class="table table-bordered table-hover custom-table">
          <thead class="thead-dark">
            <tr>
              <th class="col-no text-center">No</th>
              <th class="col-id text-center">ID</th>
              <th class="col-name">Tên người dùng</th>
              <th class="col-type text-center">Phân loại</th>
              <th class="col-desc">Mô tả chi tiết</th>
              <th class="col-action text-center">Action</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="(user, index) in users" :key="user.id">
              <td class="text-center font-weight-bold">{{ index + 1 }}</td>
              <td class="text-center text-muted">{{ user.identity_code }}</td>
              <td class="text-center">{{ user.name }}</td>
              <td class="text-center">
                <span
                  class="badge type-badge"
                  :class="user.type == 1 ? 'badge-info' : 'badge-warning'"
                >
                  {{ user.type == 1 ? 'Sinh viên' : 'Giáo viên' }}
                </span>
              </td>
              <td class="desc-cell">{{ user.description }}</td>
              <td class="text-center">
                <div class="action-cell">
                  <button
                    class="btn btn-outline-danger btn-sm"
                    @click="openDeleteConfirm(user)"
                  >
                    Xoá
                  </button>
                  <button
                    class="btn btn-success btn-sm"
                    @click="goToEdit(user.id)"
                  >
                    Sửa
                  </button>
                </div>
              </td>
            </tr>

            <tr v-if="users.length === 0 && !loading">
              <td colspan="6" class="text-center text-muted py-5">
                <i class="fa fa-search-minus fa-2x d-block mb-2"></i>
                Không tìm thấy kết quả
              </td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>

    <div v-if="showDeleteConfirmModal" class="custom-modal-overlay">
      <div class="custom-modal-content">
        <div class="text-center mb-3">
          <i class="fa fa-exclamation-triangle text-warning fa-3x"></i>
        </div>
        <h4 class="text-center mb-3">Xác nhận xóa</h4>
        <p class="text-center text-muted mb-4">
          Bạn chắc chắn muốn xóa
          <strong>{{ deleteTarget?.name }}</strong>
          ?
        </p>

        <div class="modal-btn-row">
          <button
            class="btn btn-danger btn-block"
            @click="confirmDelete"
            :disabled="loadingDelete"
          >
            <span
              v-if="loadingDelete"
              class="spinner-border spinner-border-sm mr-2"
            ></span>
            Xóa
          </button>
          <button
            class="btn btn-secondary btn-block"
            @click="closeDeleteConfirm"
            :disabled="loadingDelete"
          >
            Hủy
          </button>
        </div>
      </div>
    </div>

    <div v-if="showSuccessModal" class="custom-modal-overlay">
      <div class="custom-modal-content">
        <div class="text-center mb-3">
          <i class="fa fa-check-circle text-success fa-3x"></i>
        </div>
        <h4 class="text-center mb-3">Thành công!</h4>
        <p class="text-center text-muted mb-4">
          Xóa người dùng thành công.
        </p>
        <button class="btn btn-success btn-block" @click="closeModal">
          Đóng
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import userService from "../../api/userService";

export default {
  name: "UserSearch",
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
      loadingDelete: false
    };
  },
  mounted() {
    this.handleSearch();
  },
  methods: {
    async handleSearch() {
      this.loading = true;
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
        this.showSuccessModal = true;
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
.user-search-page {
  background: #ffffff;
  min-height: 100vh;
  padding: 0;
}

.search-strip {
  background: #f4f6f9;
  padding: 36px 0 42px;
  border-radius: 10pt;
  max-width: 1000px;
  margin: 0 auto;
}

.style-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.search-row {
  display: grid;
  grid-template-columns: 240px 1fr;
  align-items: center;
  column-gap: 16px;
}

.search-label {
  font-weight: 600;
  color: #374151;
  font-size: 18px;
}

.search-control select,
.search-control input {
  width: 90%;
  height: 54px;
  padding: 12px 18px;
  font-size: 16px;
  border-radius: 14px;
  border: 1px solid #d1d5db;
  background: #ffffff;
  text-align: center;
  box-sizing: border-box;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
}

.search-control select {
  background-image:
    linear-gradient(45deg, transparent 50%, #666 50%),
    linear-gradient(135deg, #666 50%, transparent 50%);
  background-position:
    calc(100% - 22px) 50%,
    calc(100% - 16px) 50%;
  background-size: 6px 6px;
  background-repeat: no-repeat;
  padding-right: 44px;
}

.search-control select:focus,
.search-control input:focus {
  outline: none;
  border-color: #409eff;
  box-shadow: 0 0 0 0.2rem rgba(64,158,255,0.15);
}

.search-btn-wrap {
  display: flex;
  justify-content: center;
  margin-top: 12px;
}

.search-btn-pill {
  background: #ffffff;
  color: #111827;
  font-size: 18px;
  font-weight: 700;
  padding: 14px 36px;
  border-radius: 999px;
  border: none;
  cursor: pointer;
  box-shadow: 0 10px 20px rgba(0,0,0,0.12);
}

.search-btn-pill:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.result-outside {
  max-width: 800pt;
  margin: 24px auto;
  padding: 0 16px;
}

.custom-table th {
  background: #4a7bb7;
  color: #fff;
  white-space: nowrap;
}

.col-no { width: 70px; }
.col-id { width: 120px; }
.col-type { width: 160px; }
.col-action { width: 180px; }
.col-name { width: 28%; }
.col-desc { width: 40%; }

.desc-cell {
  font-size: 1.02rem;
  white-space: normal;
  word-break: break-word;
}

.action-cell {
  display: inline-flex;
  gap: 10px;
}

.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

.custom-table {
  min-width: 980px;
  table-layout: fixed;
}

.custom-table th,
.custom-table td {
  white-space: nowrap;
  vertical-align: middle;
}

.custom-modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.5);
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
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.modal-btn-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
</style>
