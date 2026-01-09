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
            <td><router-link to="/ledger">Tìm kiếm</router-link></td>
          </tr>
          <tr>
            <td><a href="#">Thêm mới</a></td>
            <td><router-link to="/users/create">Thêm mới</router-link></td>
            <td><router-link to="/books/create">Thêm mới</router-link></td>
            <td><router-link to="/borrow">Thêm mới</router-link></td>
          </tr>
          <tr>
            <td></td>
            <td>
              <router-link to="/admin/reset-requests" style="color: #4a7fc1; font-weight: 600">
                Reset mật khẩu (admin)
              </router-link>
            </td>
            <td></td>
            <td></td>
          </tr>
          <!-- Dành cho bạn: Chức năng Số 10 -->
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
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();
const username = ref(localStorage.getItem("username") || "Người dùng");
const loginTime = ref(localStorage.getItem("loginTime") || "");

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
  background: #23272f;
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
</style>
