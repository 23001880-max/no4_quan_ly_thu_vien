<template>
  <div class="home-container">
    <button class="logout-btn" @click="logout">Đăng xuất</button>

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
            <td><router-link to="/ledger/advanced">Tìm kiếm</router-link></td>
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
              <router-link
                to="/admin/reset-requests"
                style="color: #4a7fc1; font-weight: 600"
              >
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

    <!-- No14: Thống kê số lượt mượn theo sách -->
    <div class="statistics-section">
      <h3>Thống kê lượt mượn sách:</h3>
      <div class="chart-container" v-if="statisticsData.length > 0">
        <div class="chart-wrapper">
          <!-- Trục Y -->
          <div class="y-axis">
            <span v-for="tick in yAxisTicks" :key="tick" class="y-tick">{{
              tick
            }}</span>
          </div>
          <!-- Biểu đồ cột -->
          <div class="bar-chart">
            <div
              v-for="(item, index) in statisticsData"
              :key="item.id"
              class="bar-item"
            >
              <div
                class="bar"
                :style="{ height: getBarHeight(item.borrow_count) + 'px' }"
                :title="item.book_name + ': ' + item.borrow_count + ' lượt'"
              >
                <span class="bar-value">{{ item.borrow_count }}</span>
              </div>
              <span class="bar-label">{{ truncateName(item.book_name) }}</span>
            </div>
          </div>
        </div>
        <div class="chart-x-label">Tên sách</div>
      </div>
      <div v-else-if="isLoading" class="loading-text">
        Đang tải dữ liệu thống kê...
      </div>
      <div v-else class="no-data-text">Chưa có dữ liệu thống kê</div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import { useRouter } from "vue-router";
import statisticsService from "../../api/statisticsService";

const router = useRouter();
const username = ref(localStorage.getItem("username") || "Người dùng");
const loginTime = ref(localStorage.getItem("loginTime") || "");

// --- Logic Auth ---
const logout = () => {
  if (confirm("Bạn có chắc chắn muốn đăng xuất?")) {
    localStorage.removeItem("token");
    localStorage.removeItem("username");
    localStorage.removeItem("loginTime");
    router.push("/login");
  }
};

// --- No14: Logic Thống kê ---
const statisticsData = ref([]);
const isLoading = ref(false);

const maxBorrowCount = computed(() => {
  if (statisticsData.value.length === 0) return 10;
  return Math.max(...statisticsData.value.map((item) => item.borrow_count), 1);
});

const yAxisTicks = computed(() => {
  const max = maxBorrowCount.value;
  const step = Math.ceil(max / 4);
  const ticks = [];
  for (let i = 4; i >= 0; i--) {
    ticks.push(i * step);
  }
  return ticks;
});

const getBarHeight = (count) => {
  return (count / maxBorrowCount.value) * 150;
};

const truncateName = (name) => {
  return name.length > 12 ? name.substring(0, 10) + "..." : name;
};

const fetchStatistics = async () => {
  isLoading.value = true;
  try {
    const response = await statisticsService.getBookBorrowCount(10);
    if (response.status === 200) {
      statisticsData.value = response.data;
    }
  } catch (error) {
    console.error("Lỗi lấy thống kê:", error);
  } finally {
    isLoading.value = false;
  }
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

  fetchStatistics();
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
  position: relative;
}

.user-info {
  display: flex;
  justify-content: space-between;
  border-bottom: 1px solid #3e4451;
  padding-bottom: 15px;
  margin: 20px 0;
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
  top: 20px;
  right: 30px;
  background: #d32f2f;
  color: #fff;
  padding: 0.5em 1.2em;
  border-radius: 6px;
  border: none;
  cursor: pointer;
}

/* Thống kê styles */
.statistics-section {
  margin-top: 40px;
  padding-top: 20px;
  border-top: 1px solid #3e4451;
}
.chart-container {
  position: relative;
  padding: 20px 10px 20px 50px;
}
.chart-wrapper {
  display: flex;
  align-items: flex-end;
  height: 180px;
}
.y-axis {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 150px;
  margin-right: 15px;
  padding-bottom: 20px;
}
.y-tick {
  font-size: 11px;
  color: #888;
}
.bar-chart {
  display: flex;
  align-items: flex-end;
  gap: 15px;
  height: 150px;
  border-left: 1px solid #666;
  border-bottom: 1px solid #666;
  padding-left: 10px;
}
.bar {
  width: 40px;
  background: #409eff;
  border-radius: 4px 4px 0 0;
  position: relative;
  transition: height 0.3s;
}
.bar-value {
  position: absolute;
  top: -20px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 11px;
}
.bar-label {
  margin-top: 10px;
  font-size: 10px;
  color: #aaa;
  text-align: center;
  max-width: 60px;
}
.loading-text,
.no-data-text {
  text-align: center;
  color: #888;
  padding: 30px;
}
</style>
