<template>
  <div class="panel">
    <h3>RESET</h3>
    <div class="table">
      <div class="header row">
        <div class="col no">NO</div>
        <div class="col user">Tên người dùng</div>
        <div class="col password">Mật khẩu mới</div>
        <div class="col action">Action</div>
      </div>
      <div v-if="pendingLoading" class="row center">Đang tải...</div>
      <div v-else-if="pendingList.length === 0" class="row center">
        Không có yêu cầu reset
      </div>
      <div v-else>
        <div
          v-for="(item, idx) in pendingList"
          :key="item.login_id"
          class="row"
        >
          <div class="col no">{{ idx + 1 }}</div>
          <div class="col user">
            <div class="name">{{ item.user_name || item.login_id }}</div>
            <div class="loginid">{{ item.login_id }}</div>
          </div>
          <div class="col password">
            <input
              type="password"
              v-model="newPasswords[item.login_id]"
              :class="{ error: rowErrors[item.login_id] }"
              placeholder="Nhập mật khẩu mới"
            />
            <div v-if="rowErrors[item.login_id]" class="error-msg">
              {{ rowErrors[item.login_id] }}
            </div>
          </div>
          <div class="col action">
            <button
              type="button"
              :disabled="resetLoading"
              @click="resetOne(item)"
            >
              Reset
            </button>
          </div>
        </div>
      </div>
    </div>
    <p v-if="resetGeneralError" class="error-msg center">
      {{ resetGeneralError }}
    </p>
    <p v-if="resetGeneralSuccess" class="success-msg center">
      {{ resetGeneralSuccess }}
    </p>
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
.panel {
  border: 1.5px solid #bfc5cc;
  padding: 16px 20px;
  border-radius: 4px;
  background: #fff;
  margin: 24px;
}

h3 {
  margin: 0 0 12px 0;
  font-size: 1rem;
  font-weight: 600;
  letter-spacing: 0.5px;
}

.table {
  border: 1px solid #bfc5cc;
  border-radius: 4px;
  padding: 8px;
  color: #000;
}

.row {
  display: grid;
  grid-template-columns: 60px 1.4fr 1.4fr 0.8fr;
  gap: 8px;
  align-items: center;
  padding: 6px 4px;
  border-bottom: 1px solid #e1e4e8;
}

.row:last-child {
  border-bottom: none;
}

.header {
  font-weight: 600;
  color: #222;
}

.col.no {
  text-align: center;
  color: black;
}

.col.user {
  font-size: 0.98rem;
  color: black;
}

.col.user .loginid {
  font-size: 0.88rem;
  color: #555;
}

.col.password input {
  width: 70%;
  height: 32px;
  background: #e5e7e9;
  border: 1px solid #bfc5cc;
  border-radius: 2px;
  padding: 0 8px;
  font-size: 0.98rem;
  color: #222;
}

input.error {
  border: 1.5px solid #e74c3c;
}

.col.action button {
  width: 80%;
  padding: 8px;
  background: rgb(74, 127, 193);
}

.error-msg {
  color: #d32f2f;
  font-size: 0.92rem;
  margin-top: 6px;
}

.success-msg {
  color: #2e7d32;
  font-size: 0.95rem;
  margin-top: 10px;
}

.center {
  grid-column: 1 / -1;
  text-align: center;
}
</style>
