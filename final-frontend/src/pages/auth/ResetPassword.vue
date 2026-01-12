<template>
  <div class="request-box">
    <form @submit.prevent="submitRequest">
      <div class="row">
        <label for="loginId">Người dùng</label>
        <input
          id="loginId"
          type="text"
          v-model="loginId"
          :class="{ error: errorMsg }"
          autocomplete="username"
        />
      </div>
      <div class="btn-row">
        <button type="submit" :disabled="loading">
          Gửi yêu cầu reset password
        </button>
      </div>
      <p v-if="errorMsg" class="error-msg">{{ errorMsg }}</p>
      <p v-if="successMsg" class="success-msg">{{ successMsg }}</p>
    </form>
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
.request-box {
  border: 1.5px solid #bfc5cc;
  padding: 42px 22px;
  border-radius: 6px;
  max-width: 640px;
  margin: 60px auto;
  background: #fff;
}

.row {
  display: flex;
  align-items: center;
  gap: 16px;
  justify-content: center;
  margin-bottom: 18px;
}

label {
  min-width: 100px;
  font-size: 1rem;
  color: #222;
  text-align: left;
}

input[type="text"] {
  width: 260px;
  height: 34px;
  background: #d6dadf;
  border: 1px solid #bfc5cc;
  border-radius: 2px;
  padding: 0 10px;
  font-size: 1rem;
  color: #222;
}

input.error {
  border: 1.5px solid #e74c3c;
}

.btn-row {
  text-align: center;
  margin-top: 40px;
  margin-left: 100px;
}

button {
  background: #4a7fc1;
  color: #fff;
  border: none;
  border-radius: 4px;
  font-size: 1.05rem;
  font-weight: 600;
  padding: 10px 30px;
  cursor: pointer;
  box-shadow: 0 2px 2px #0001;
  transition: background 0.2s;
}

button:hover {
  background: #3566a3;
}

button:disabled {
  background: #9fb7d5;
  cursor: not-allowed;
}

.error-msg {
  color: #d32f2f;
  font-size: 0.95rem;
  margin-top: 10px;
  text-align: center;
}

.success-msg {
  color: #2e7d32;
  font-size: 0.95rem;
  margin-top: 10px;
  text-align: center;
}
</style>
