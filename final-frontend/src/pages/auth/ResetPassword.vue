<template>
  <div class="reset-password-container">
    <div class="form-container">
      <h2 class="page-title">Reset Password</h2>

      <form @submit.prevent="submitRequest" class="reset-form">
        <!-- Người dùng -->
        <div class="form-group">
          <label for="loginId">Người dùng</label>
          <input
            type="text"
            id="loginId"
            v-model="loginId"
            class="form-control"
            :class="{ 'is-invalid': errorMsg }"
            autocomplete="username"
          />
          <span v-if="errorMsg" class="error-message">{{ errorMsg }}</span>
        </div>

        <!-- Success Message -->
        <div v-if="successMsg" class="success-message-box">
          {{ successMsg }}
        </div>

        <!-- Button -->
        <div class="form-actions">
          <button type="submit" class="btn btn-primary" :disabled="loading">
            {{ loading ? "Đang xử lý..." : "Gửi yêu cầu reset password" }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import authService from "../../api/authService";

const loginId = ref("");
const loading = ref(false);
const errorMsg = ref("");
const successMsg = ref("");

const submitRequest = async () => {
  errorMsg.value = "";
  successMsg.value = "";
  if (!loginId.value) {
    errorMsg.value = "Hãy nhập login id";
    return;
  }
  if (loginId.value.length < 4) {
    errorMsg.value = "Hãy nhập login id tối thiểu 4 ký tự";
    return;
  }

  loading.value = true;
  try {
    const res = await authService.requestReset(loginId.value);
    if (res.status === 200) {
      successMsg.value = res.message || "Gửi yêu cầu thành công.";
      loginId.value = "";
    } else {
      errorMsg.value = res.message || "Gửi yêu cầu thất bại.";
    }
  } catch (err) {
    errorMsg.value = "Lỗi kết nối.";
  } finally {
    loading.value = false;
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
.reset-password-container {
  min-height: 100vh;
  background: #ffffff;
  padding: 40px 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

/* FORM WRAPPER */
.form-container {
  width: 100%;
  max-width: 700px;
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
}

/* FORM BODY */
.reset-form {
  padding: 30px;
}

/* FORM ROW */
.form-group {
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 20px;
  margin-bottom: 20px;
  align-items: start;
}

.form-group label {
  font-weight: 500;
  color: #333;
  padding-top: 0;
  text-align: left;
}

/* INPUT */
.form-control {
  width: 100%;
  padding: 10px 15px;
  border: 1px solid #d0d0d0;
  background: #f8f8f8;
  font-size: 14px;
  color: #333;
  font-family: inherit;
}

.form-control:focus {
  outline: none;
  border-color: #4285f4;
  background: white;
}

.form-control.is-invalid {
  border-color: #d32f2f;
}

/* ERROR */
.error-message {
  display: block;
  color: #d32f2f;
  font-size: 12px;
  margin-top: 5px;
  grid-column: 2;
}

/* SUCCESS MESSAGE BOX */
.success-message-box {
  background: #e8f5e9;
  border: 1px solid #4caf50;
  color: #2e7d32;
  padding: 12px 15px;
  border-radius: 4px;
  margin-bottom: 20px;
  font-size: 14px;
  text-align: center;
}

/* ACTION BUTTONS */
.form-actions {
  margin-top: 40px;
  text-align: center;
}

.btn {
  border: none;
  padding: 12px 50px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  border-radius: 2px;
  transition: background 0.3s;
}

.btn-primary {
  background: #4285f4;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #3367d6;
}

.btn-primary:disabled {
  background: #9e9e9e;
  cursor: not-allowed;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .form-group {
    grid-template-columns: 1fr;
    gap: 10px;
  }

  .form-group label {
    padding-top: 0;
  }

  .error-message {
    grid-column: 1;
  }
}
</style>
