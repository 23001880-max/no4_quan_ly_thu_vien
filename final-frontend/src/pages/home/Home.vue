<template>
  <div class="home-container">
    <div class="user-info">
      <div>
        Tên login: <b>{{ username }}</b>
      </div>
      <div>Thời gian login: {{ loginTime }}</div>
    </div>

    <div class="home-content">
      <table class="menu-table">
        <thead>
          <tr>
            <th>Phòng học</th>
            <th>Người dùng</th>
            <th>Sách</th>
            <th>Mượn/Trả sách</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><router-link to="/rooms">Tìm kiếm</router-link></td>
            <td><router-link to="/users">Tìm kiếm</router-link></td>
            <td><router-link to="/books">Tìm kiếm</router-link></td>
            <<<<<<< HEAD
            <td><router-link to="/ledger/advanced">Tìm kiếm</router-link></td>
            =======
            <td><router-link to="/ledger">Tìm kiếm</router-link></td>
            >>>>>>> feature-no1-login-home
          </tr>
          <tr>
            <td><a href="#">Thêm mới</a></td>
            <td><router-link to="/users/create">Thêm mới</router-link></td>
            <td><router-link to="/books/create">Thêm mới</router-link></td>
            <td><router-link to="/borrow">Thêm mới</router-link></td>
          </tr>
          <!-- Dòng dành cho bạn: Chức năng Số 10 -->
          <tr>
            <td></td>
            <td></td>
            <td></td>
            <td>
              <router-link
                to="/ledger/advanced"
                style="color: #ff9800; font-weight: bold"
                >Sổ cái nâng cao</router-link
              >
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
  <button class="logout-btn" @click="logout">Đăng xuất</button>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const username = ref(localStorage.getItem("username") || "Người dùng");
const loginTime = ref(localStorage.getItem("loginTime") || "");

const logout = () => {
  localStorage.removeItem("token");
  localStorage.removeItem("username");
  localStorage.removeItem("loginTime");
  router.push("/login");
};

onMounted(() => {
  if (!localStorage.getItem("token")) {
    router.push("/login");
    return;
  }

  if (!loginTime.value) {
    const now = new Date();
    loginTime.value = now.toLocaleString();
    localStorage.setItem("loginTime", loginTime.value);
  }
});
</script>

<style scoped>
.home-container {
  max-width: 900px;
  margin: 50px auto;
  padding: 30px;
  background: #23272f; /* Màu nền tối bạn đã chọn */
  border-radius: 12px;
  color: white;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
}
.user-info {
  display: flex;
  justify-content: space-between;
  border-bottom: 1px solid #3e4451;
  padding-bottom: 15px;
  margin-bottom: 20px;
}
.menu-table {
  width: 100%;
  border-collapse: collapse;
}
.menu-table th {
  text-align: left;
  padding: 10px;
  background: #343a46;
}
.menu-table td {
  padding: 15px 10px;
  border-bottom: 1px solid #3e4451;
}
a,
.router-link {
  color: #646cff;
  text-decoration: none;
}
a:hover {
  text-decoration: underline;
}

.logout-btn {
  position: absolute;
  top: 18px;
  right: 32px;
  z-index: 10;
  background: #d32f2f;
  color: #fff;
  padding: 0.5em 1.2em;
  border-radius: 6px;
  border: none;
  font-size: 1em;
  cursor: pointer;
}
.logout-btn:hover {
  background: #b71c1c;
}
</style>
