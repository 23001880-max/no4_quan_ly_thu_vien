<template>
  <div class="reset-container">
    <div class="content-wrapper">
      <h2 class="page-title">Yêu cầu đổi mật khẩu</h2>

      <div class="table-container">
        <table class="data-table">
          <thead>
            <tr>
              <th class="col-no">No</th>
              <th class="col-user">Tên người dùng</th>
              <th class="col-password">Mật khẩu mới</th>
              <th class="col-action">Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="pendingLoading">
              <td colspan="4" class="text-center">Đang tải...</td>
            </tr>
            <tr v-else-if="pendingList.length === 0">
              <td colspan="4" class="text-center">Không có yêu cầu reset</td>
            </tr>
            <template v-else>
              <tr v-for="(item, idx) in pendingList" :key="item.login_id">
                <td class="col-no">{{ idx + 1 }}</td>
                <td class="col-user">
                  {{ item.user_name || item.login_id }}
                </td>
                <td class="col-password">
                  <input
                    type="password"
                    v-model="newPasswords[item.login_id]"
                    :class="{ 'is-invalid': rowErrors[item.login_id] }"
                    placeholder="Nhập mật khẩu mới"
                    class="password-input"
                  />
                  <div v-if="rowErrors[item.login_id]" class="error-message">
                    {{ rowErrors[item.login_id] }}
                  </div>
                </td>
                <td class="col-action">
                  <button
                    type="button"
                    :disabled="resetLoading"
                    @click="resetOne(item)"
                    class="btn-reset"
                  >
                    Reset
                  </button>
                </td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>

      <!-- Messages -->
      <div v-if="resetGeneralError" class="message-box error-box">
        {{ resetGeneralError }}
      </div>
      <div v-if="resetGeneralSuccess" class="message-box success-box">
        {{ resetGeneralSuccess }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { onMounted, reactive, ref } from "vue";
import authService from "../../api/authService";

const pendingList = ref([]);
const pendingLoading = ref(false);
const newPasswords = reactive({});
const rowErrors = reactive({});
const resetGeneralError = ref("");
const resetGeneralSuccess = ref("");
const resetLoading = ref(false);

const loadPending = async () => {
  pendingLoading.value = true;
  resetGeneralError.value = "";
  try {
    const res = await authService.listPendingResets();
    if (res.status === 200) {
      pendingList.value = res.data || [];
      pendingList.value.forEach((item) => {
        if (!newPasswords[item.login_id]) newPasswords[item.login_id] = "";
        rowErrors[item.login_id] = "";
      });
    } else {
      resetGeneralError.value = res.message || "Không thể tải danh sách.";
    }
  } catch (err) {
    resetGeneralError.value = "Lỗi kết nối.";
  } finally {
    pendingLoading.value = false;
  }
};

onMounted(loadPending);

const resetOne = async (item) => {
  resetGeneralSuccess.value = "";
  rowErrors[item.login_id] = "";
  const pwd = newPasswords[item.login_id] || "";
  if (pwd.length < 6) {
    rowErrors[item.login_id] = "Hãy nhập mật khẩu tối thiểu 6 ký tự";
    return;
  }
  resetLoading.value = true;
  try {
    const res = await authService.resetPassword({
      loginId: item.login_id,
      token: item.reset_password_token,
      newPassword: pwd,
    });
    if (res.status === 200) {
      resetGeneralSuccess.value = `Đã reset mật khẩu cho ${
        item.user_name || item.login_id
      }`;
      newPasswords[item.login_id] = "";
      await loadPending();
    } else {
      resetGeneralError.value = res.message || "Reset thất bại.";
    }
  } catch (err) {
    resetGeneralError.value = "Lỗi kết nối.";
  } finally {
    resetLoading.value = false;
  }
};
</script>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* CONTAINER */
.reset-container {
  min-height: 100vh;
  background: #ffffff;
  padding: 40px 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

/* CONTENT WRAPPER */
.content-wrapper {
  width: 100%;
  max-width: 900px;
  background: white;
  border: 2px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* HEADER */
.page-title {
  background: #f5f5f5;
  padding: 20px 30px;
  border-bottom: 2px solid #e0e0e0;
  font-size: 24px;
  font-weight: 600;
  color: #333;
  margin: 0;
}

/* TABLE CONTAINER */
.table-container {
  padding: 30px;
}

/* TABLE */
.data-table {
  width: 100%;
  border-collapse: collapse;
  border: 1px solid #ddd;
}

.data-table thead {
  background-color: #f8f9fa;
}

.data-table th {
  padding: 12px;
  text-align: center;
  font-weight: 600;
  color: #333;
  border-top: 1px solid #ddd;
  border-bottom: 1px solid #ddd;
  font-size: 14px;
}

.data-table th:first-child {
  border-left: 1px solid #ddd;
}

.data-table th:last-child {
  border-right: 1px solid #ddd;
}

.data-table td {
  padding: 12px;
  border-bottom: 1px solid #ddd;
  font-size: 14px;
  color: #333;
}

.data-table td:first-child {
  border-left: 1px solid #ddd;
}

.data-table td:last-child {
  border-right: 1px solid #ddd;
}

.data-table tbody tr:hover {
  background-color: #f8f9fa;
}

/* COLUMNS */
.col-no {
  width: 80px;
  text-align: center;
}

.col-user {
  width: 25%;
}

.col-password {
  width: 40%;
}

.col-action {
  width: 15%;
  text-align: center;
}

/* PASSWORD INPUT */
.password-input {
  width: 100%;
  max-width: 300px;
  padding: 8px 12px;
  border: 1px solid #d0d0d0;
  background: #f8f8f8;
  font-size: 14px;
  color: #333;
  font-family: inherit;
  border-radius: 2px;
}

.password-input:focus {
  outline: none;
  border-color: #4285f4;
  background: white;
}

.password-input.is-invalid {
  border-color: #d32f2f;
}

/* ERROR MESSAGE */
.error-message {
  color: #d32f2f;
  font-size: 12px;
  margin-top: 4px;
}

/* BUTTON */
.btn-reset {
  background: #4285f4;
  color: white;
  border: none;
  padding: 8px 24px;
  font-size: 14px;
  font-weight: 500;
  cursor: pointer;
  border-radius: 2px;
  transition: background 0.3s;
}

.btn-reset:hover:not(:disabled) {
  background: #3367d6;
}

.btn-reset:disabled {
  background: #9e9e9e;
  cursor: not-allowed;
}

/* TEXT CENTER */
.text-center {
  text-align: center;
  color: #666;
  padding: 20px;
}

/* MESSAGE BOXES */
.message-box {
  margin: 0 30px 30px 30px;
  padding: 12px 15px;
  border-radius: 4px;
  font-size: 14px;
  text-align: center;
}

.error-box {
  background: #ffebee;
  border: 1px solid #d32f2f;
  color: #c62828;
}

.success-box {
  background: #e8f5e9;
  border: 1px solid #4caf50;
  color: #2e7d32;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .content-wrapper {
    max-width: 100%;
  }

  .table-container {
    padding: 15px;
    overflow-x: auto;
  }

  .data-table {
    min-width: 600px;
  }

  .password-input {
    max-width: 200px;
  }
}
</style>
