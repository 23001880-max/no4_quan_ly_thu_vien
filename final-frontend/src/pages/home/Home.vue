<template>
  <div class="home-container">
    <button class="logout-btn" @click="logout">Đăng xuất</button>
    <router-link to="/admin/reset-requests" class="reset-password-btn"
      >Đổi mật khẩu</router-link
    >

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
            <th>Người dùng</th>
            <th>Sách</th>
            <th>Mượn/Trả sách</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><router-link to="/users">Tìm kiếm</router-link></td>
            <td><router-link to="/books">Tìm kiếm</router-link></td>
            <td><router-link to="/borrow">Mượn sách</router-link></td>
          </tr>
          <tr>
            <td><router-link to="/users/create">Đăng ký</router-link></td>
            <td><router-link to="/books/create">Đăng ký</router-link></td>
            <td>
              <router-link
                to="/ledger/advanced"
                style="color: #4a7fc1; font-weight: 600"
                >Sổ cái</router-link
              >
            </td>
          </tr>
          <tr>
            <td>
              <router-link
                to="/users/borrow-history"
                style="color: #4a7fc1; font-weight: 600"
              >
                Lịch sử mượn
              </router-link>
            </td>
            <td>
              <router-link
                to="/books/borrow-history"
                style="color: #4a7fc1; font-weight: 600"
              >
                Lịch sử mượn
              </router-link>
            </td>
            <td>
              <router-link to="/ledger" style="color: #4a7fc1; font-weight: 600"
                >Sổ cái mượn - trả sách</router-link
              >
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- No14: Thống kê số lượt mượn theo sách -->
    <div class="statistics-section">
      <h3 class="stats-title">Thống kê</h3>
      <div class="chart-container" v-if="statisticsData.length > 0">
        <div class="chart-content">
          <!-- Trục Y Label -->
          <div class="y-axis-label">Số lượt mượn</div>

          <div class="chart-wrapper">
            <!-- Grid lines -->
            <div class="grid-lines">
              <div
                v-for="tick in yAxisTicks"
                :key="'grid-' + tick"
                class="grid-line"
              ></div>
            </div>

            <!-- Trục Y Ticks -->
            <div class="y-axis">
              <span v-for="tick in yAxisTicks" :key="tick" class="y-tick">{{
                tick
              }}</span>
            </div>

            <!-- Biểu đồ cột -->
            <div class="bar-chart">
              <div
                v-for="item in statisticsData"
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
                <span class="bar-label">{{
                  truncateName(item.book_name)
                }}</span>
              </div>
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

const yAxisStep = computed(() =>
  Math.max(Math.ceil(maxBorrowCount.value / 4), 1)
);

const yAxisTicks = computed(() => {
  const step = yAxisStep.value;
  const ticks = [];
  for (let i = 4; i >= 0; i--) {
    ticks.push(i * step);
  }
  return ticks;
});

const getBarHeight = (count) => {
  const maxTick = yAxisStep.value * 4;
  return (count / maxTick) * 150;
};

const truncateName = (name) => {
  return name;
};

const fetchStatistics = async () => {
  isLoading.value = true;
  try {
    const response = await statisticsService.getBookBorrowCount(8);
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
  max-width: 1000px;
  margin: 50px auto;
  padding: 30px;
  background: #ffffff;
  border-radius: 12px;
  color: #213547;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  position: relative;
  border: 1px solid #e0e0e0;
}

.user-info {
  text-align: left;
  border-bottom: 1px solid #e0e0e0;
  padding-bottom: 15px;
  margin: 20px 0;
}

.menu-table {
  width: 100%;
  border-collapse: collapse;
}
.menu-table th {
  text-align: center;
  padding: 10px;
  background: #f5f5f5;
  color: #213547;
  border: none;
}
.menu-table td {
  padding: 15px 10px;
  border: none;
}

a,
.router-link {
  color: #4a7bb7;
  text-decoration: none;
}
a:hover {
  text-decoration: underline;
  color: #3a6ba0;
}

.logout-btn {
  position: absolute;
  top: 20px;
  right: 30px;
  background: #d32f2f;
  color: #fff;
  padding: 10px 20px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  width: 150px;
  text-align: center;
  font-size: 14px;
  font-weight: 500;
}

.reset-password-btn {
  position: absolute;
  top: 65px;
  right: 30px;
  background: #4a7ba7;
  color: #fff !important;
  padding: 10px 20px;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  text-decoration: none !important;
  display: inline-block;
  width: 150px;
  text-align: center;
  font-size: 14px;
  font-weight: 500;
  box-sizing: border-box;
}

.reset-password-btn:hover,
.reset-password-btn:active,
.reset-password-btn:visited,
.reset-password-btn:focus {
  color: #fff !important;
  text-decoration: none !important;
}

/* Thống kê styles */
.statistics-section {
  margin-top: 40px;
  padding-top: 20px;
  border-top: 1px solid #e0e0e0;
}

.stats-title {
  text-align: left;
  margin-bottom: 30px;
  font-size: 1.2rem;
  color: #333;
}

.chart-content {
  display: flex;
  position: relative;
  padding-top: 10px;
}

.y-axis-label {
  writing-mode: vertical-rl;
  transform: rotate(180deg);
  text-align: center;
  font-size: 13px;
  font-weight: bold;
  color: #555;
  margin-right: 15px;
}

.chart-container {
  position: relative;
  padding: 10px 10px 40px 10px; /* Thêm padding bottom cho label */
}

.chart-wrapper {
  display: flex;
  align-items: flex-end;
  height: 200px;
  flex: 1;
  position: relative;
}

.grid-lines {
  position: absolute;
  left: 45px;
  right: 0;
  bottom: 0; /* Đổi từ top: 0 sang bottom: 0 */
  height: 150px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  pointer-events: none;
  z-index: 0;
}

.grid-line {
  width: 100%;
  border-top: 1px solid #eee;
}

.grid-line:last-child {
  border-top: 1px solid #999; /* Baseline đậm hơn */
}

.y-axis {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  height: 150px;
  width: 45px;
  padding-bottom: 0px;
  z-index: 1;
}

.y-tick {
  font-size: 12px;
  color: #666;
  text-align: right;
  padding-right: 12px;
  height: 0;
  display: flex;
  align-items: center;
  justify-content: flex-end;
}

.bar-chart {
  display: flex;
  align-items: flex-end;
  gap: 25px;
  height: 150px;
  padding-left: 15px;
  flex: 1;
  z-index: 1;
}

.bar-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-end;
  min-width: 80px;
  height: 100%;
  position: relative;
}

.bar {
  width: 60px;
  background: #3498db;
  border-radius: 4px 4px 0 0;
  position: relative;
  transition: height 0.3s, background-color 0.2s;
}

.bar:hover {
  background: #2980b9;
}

.bar-value {
  position: absolute;
  top: -22px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 12px;
  font-weight: bold;
  color: #333;
}

.bar-label {
  position: absolute;
  top: 100%;
  left: 50%;
  transform: translateX(-50%);
  margin-top: 8px;
  font-size: 11px;
  color: #555;
  text-align: center;
  word-wrap: break-word;
  width: 100%;
  line-height: 1.2;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
  height: 2.4em;
}

.chart-x-label {
  text-align: center;
  margin-top: 45px;
  font-weight: bold;
  font-size: 13px;
  color: #555;
  padding-left: 60px;
}

.loading-text,
.no-data-text {
  text-align: center;
  color: #666;
  padding: 30px;
}
</style>
