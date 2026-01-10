<template>
  <div class="user-search-page container-fluid">

    <!-- SEARCH -->
    <div class="card shadow-sm mb-4 search-card">
      <div class="card-body">
        <div class="login-style-form">

          <!-- Phân loại -->
          <div class="search-row">
            <label class="search-label">Phân loại</label>
            <div class="search-control">
              <select v-model="searchParams.type">
                <option value="">-- Tất cả --</option>
                <option value="1">Sinh viên</option>
                <option value="2">Giáo viên</option>
              </select>
            </div>
          </div>

          <!-- Từ khóa -->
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

          <!-- Button -->
          <div class="search-btn-wrap">
            <button class="btn btn-primary btn-lg btn-block search-btn" @click="handleSearch">
              <span v-if="loading" class="spinner-border spinner-border-sm mr-2"></span>
              Tìm kiếm
            </button>
          </div>

        </div>
      </div>
    </div>

    <!-- RESULT -->
    <div class="card shadow-sm result-card">
      <div class="card-body">

        <p class="font-weight-bold text-success mb-3">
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
                    <button class="btn btn-outline-danger btn-sm" @click="confirmDelete(user)">
                      Xoá
                    </button>
                    <button class="btn btn-success btn-sm" @click="goToEdit(user.id)">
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
    </div>

    <!-- Success Notification -->
    <div v-if="showSuccessModal" class="custom-modal-overlay">
      <div class="custom-modal-content">
        <div class="text-center mb-3">
          <i class="fa fa-check-circle text-success fa-3x"></i>
        </div>
        <h4 class="text-center mb-3">Thành công!</h4>
        <p class="text-center text-muted mb-4">Xóa người dùng thành công.</p>
        <button class="btn btn-success btn-block" @click="closeModal">Đóng</button>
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
        keyword: ""
      },
      users: [],
      loading: false,
      showSuccessModal: false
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
    confirmDelete(user) {
      if (confirm(`Bạn chắc chắn muốn xóa ${user.name}?`)) {
        this.deleteUser(user.id);
      }
    },
    async deleteUser(id) {
      try {
        await userService.deleteUser(id);
        this.showSuccessModal = true;
        this.handleSearch();
      } catch (err) {
        alert(err.message);
      }
    },
    closeModal() {
      this.showSuccessModal = false;
    },
    goToEdit(id) {
      this.$router.push({ name: "UserEdit", params: { id } });
    }
  }
};
</script>

<style scoped>
.user-search-page {
  background: #f4f6f9;
  min-height: 100vh;
  padding: 20px;
}

.search-card {
  max-width: 620px;
  margin: 0 auto 24px;
  border-radius: 14px;
}

.login-style-form {
  padding: 6px;
}

.search-row {
  display: grid;
  grid-template-columns: 120px 1fr;
  align-items: center;
  gap: 12px;
  margin-bottom: 14px;
}

.search-label {
  font-weight: 700;
  color: #495057;
}

.search-control select,
.search-control input {
  width: 100%;
  height: 48px;
  padding: 10px 14px;
  font-size: 1rem;
  border-radius: 10px;
  border: 1px solid #ced4da;
  box-sizing: border-box;
  text-align: center;
  text-align-last: center;
}

.search-control select {
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-image:
    linear-gradient(45deg, transparent 50%, #666 50%),
    linear-gradient(135deg, #666 50%, transparent 50%);
  background-position:
    calc(100% - 20px) 50%,
    calc(100% - 14px) 50%;
  background-size: 6px 6px;
  background-repeat: no-repeat;
}

.search-control select:focus,
.search-control input:focus {
  outline: none;
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.2rem rgba(13,110,253,0.2);
}

.search-btn-wrap {
  margin-top: 10px;
  display: flex;
  justify-content: center;
}

.search-btn {
  border-radius: 999px;
  font-weight: 700;
  padding: 12px;
  box-shadow: 0 6px 14px rgba(0,0,0,0.12);
}

.result-card {
  max-width: 95vw;
  margin: 0 auto;
  border-radius: 12px;
}

.custom-table th {
  background: #343a40;
  color: #fff;
  white-space: nowrap;
}

.col-no { width: 70px; }
.col-id { width: 120px; }
.col-type { width: 160px; }
.col-action { width: 180px; }
.col-name{ width: 28%; }
.col-desc{ width: 40%; }

.desc-cell {
  font-size: 1.02rem;
}

.action-cell {
  display: inline-flex;
  gap: 10px;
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
  animation: fadeIn 0.3s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}

/* Mobile: giữ bảng giống desktop (không bóp cột), cho scroll ngang mượt */
.table-responsive {
  overflow-x: auto;
  -webkit-overflow-scrolling: touch;
}

/* Bắt buộc table giữ đúng độ rộng, không tự co lại */
.custom-table {
  min-width: 980px;        /* chỉnh số này theo layout desktop của bạn */
  table-layout: fixed;     /* cố định layout giống desktop */
}

/* Không xuống dòng làm “vỡ” layout */
.custom-table th,
.custom-table td {
  white-space: nowrap;
  vertical-align: middle;
}

/* Riêng mô tả cho phép xuống dòng để không quá dài (tuỳ bạn) */
.desc-cell {
  white-space: normal;     /* cho phép wrap */
  word-break: break-word;
}

/* Tối ưu bấm trên mobile: nút không bị dính nhau */
.action-cell {
  flex-wrap: nowrap;
}

/* Mobile: giảm padding để giống desktop hơn mà vẫn gọn */
@media (max-width: 576px) {
  .user-search-page {
    padding: 12px;
  }

  .custom-table th,
  .custom-table td {
    padding: 10px 12px;
    font-size: 0.95rem;
  }
}

</style>
