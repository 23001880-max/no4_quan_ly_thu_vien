<template>
  <div class="login-outer">
    <div class="login-box">
      <form @submit.prevent="handleLogin">
        <!-- Người dùng -->
        <div class="form-row">
          <label for="username">Người dùng</label>
          <div class="input-wrapper">
            <input
              v-model="username"
              id="username"
              type="text"
              :class="{ error: errors.username }"
              autocomplete="username"
            />
            <div v-if="errors.username" class="error-msg">
              {{ errors.username }}
            </div>
          </div>
        </div>

        <!-- Password -->
        <div class="form-row">
          <label for="password">Password</label>
          <div class="input-wrapper">
            <input
              v-model="password"
              id="password"
              type="password"
              :class="{ error: errors.password }"
              autocomplete="current-password"
            />
            <div v-if="errors.password" class="error-msg">
              {{ errors.password }}
            </div>
          </div>
        </div>

        <!-- Quên password -->
        <div class="forgot-row">
          <a href="#" @click.prevent="goToReset">Quên password</a>
        </div>

        <!-- Đăng nhập button -->
        <div class="btn-row">
          <button type="submit" :disabled="loading" class="btn-login">
            {{ loading ? "Đang xử lý..." : "Đăng nhập" }}
          </button>
        </div>

        <!-- Error message -->
        <div v-if="errors.general" class="error-msg center">
          {{ errors.general }}
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from "vue";
import { useRouter } from "vue-router";
import authService from "../../api/authService";

const username = ref("");
const password = ref("");
const loading = ref(false);
const errors = reactive({ username: "", password: "", general: "" });
const router = useRouter();

const validate = () => {
  errors.username = "";
  errors.password = "";
  errors.general = "";
  let valid = true;
  if (!username.value) {
    errors.username = "Hãy nhập login id";
    valid = false;
  } else if (username.value.length < 4) {
    errors.username = "Hãy nhập login id tối thiểu 4 ký tự";
    valid = false;
  }
  if (!password.value) {
    errors.password = "Hãy nhập password";
    valid = false;
  } else if (password.value.length < 6) {
    errors.password = "Hãy nhập login id tối thiểu 6 ký tự";
    valid = false;
  }
  return valid;
};

const handleLogin = async () => {
  if (!validate()) return;
  loading.value = true;
  errors.general = "";
  try {
    const res = await authService.login({
      username: username.value,
      password: password.value,
    });
    if (res.status === 200) {
      localStorage.setItem("token", res.data.token || "");
      localStorage.setItem("username", res.data.login_id || username.value);
      // Lưu thời gian login
      const now = new Date();
      const y = now.getFullYear();
      const m = String(now.getMonth() + 1).padStart(2, "0");
      const d = String(now.getDate()).padStart(2, "0");
      const h = String(now.getHours()).padStart(2, "0");
      const i = String(now.getMinutes()).padStart(2, "0");
      localStorage.setItem("loginTime", `${y}-${m}-${d} ${h}:${i}`);
      router.push("/");
    } else {
      if (res.status === 401) {
        errors.username = "login id và password không đúng";
        errors.password = "login id và password không đúng";
      } else {
        errors.general = res.message || "Đăng nhập thất bại";
      }
    }
  } catch (e) {
    errors.general = "Lỗi kết nối hoặc sai thông tin đăng nhập";
  } finally {
    loading.value = false;
  }
};

const goToReset = () => {
  router.push("/reset-password");
};

const goToRegister = () => {
  router.push("/users/create");
};
</script>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* CONTAINER */
.login-outer {
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 100vh;
  background: #ffffff;
}

/* LOGIN BOX */
.login-box {
  width: 100%;
  max-width: 450px;
  padding: 40px 50px;
  border: 2px solid #333;
  background: #fff;
}

/* FORM ROW */
.form-row {
  display: grid;
  grid-template-columns: 120px 1fr;
  gap: 15px;
  margin-bottom: 20px;
  align-items: start;
}

/* LABEL */
label {
  font-size: 16px;
  font-weight: 400;
  color: #000;
  padding-top: 8px;
  text-align: left;
}

/* INPUT WRAPPER */
.input-wrapper {
  width: 100%;
}

/* INPUT */
input[type="text"],
input[type="password"] {
  width: 100%;
  height: 38px;
  background: #e8f0fe;
  border: 1px solid #999;
  padding: 0 12px;
  font-size: 15px;
  color: #000;
  font-family: inherit;
}

input[type="text"]:focus,
input[type="password"]:focus {
  outline: none;
  border-color: #4285f4;
  background: #fff;
}

input.error {
  border-color: #d32f2f;
}

/* ERROR MESSAGE */
.error-msg {
  color: #d32f2f;
  font-size: 13px;
  margin-top: 4px;
}

/* FORGOT PASSWORD */
.forgot-row {
  text-align: center;
  margin-bottom: 25px;
}

.forgot-row a {
  color: #000;
  font-size: 15px;
  text-decoration: underline;
  cursor: pointer;
  font-style: italic;
}

.forgot-row a:hover {
  color: #4285f4;
}

/* BUTTON ROW */
.btn-row {
  text-align: center;
  margin-bottom: 15px;
}

/* LOGIN BUTTON */
.btn-login {
  background: #5b8fc9;
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  font-weight: 500;
  padding: 10px 40px;
  cursor: pointer;
  transition: background 0.3s;
}

.btn-login:hover:not(:disabled) {
  background: #4a7fc1;
}

.btn-login:disabled {
  background: #9e9e9e;
  cursor: not-allowed;
}

/* CENTER */
.center {
  text-align: center;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .login-box {
    max-width: 90%;
    padding: 30px 25px;
  }

  .form-row {
    grid-template-columns: 1fr;
    gap: 8px;
  }

  label {
    padding-top: 0;
  }
}
</style>
