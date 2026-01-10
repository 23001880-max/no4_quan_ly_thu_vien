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

    <!-- No14: Thống kê số lượt mượn theo sách -->
    <div class="statistics-section">
      <h3>Thống kê:</h3>
      <div class="chart-container" v-if="statisticsData.length > 0">
        <div class="chart-wrapper">
          <!-- Trục Y với các giá trị -->
          <div class="y-axis">
            <span v-for="tick in yAxisTicks" :key="tick" class="y-tick">{{ tick }}</span>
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
        <div class="chart-y-label">Số lượt mượn</div>
      </div>
      <div v-else-if="isLoading" class="loading-text">Đang tải dữ liệu...</div>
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

// No14: Thống kê
const statisticsData = ref([]);
const isLoading = ref(false);
const maxBorrowCount = computed(() => {
  if (statisticsData.value.length === 0) return 20;
  return Math.max(...statisticsData.value.map(item => item.borrow_count), 1);
});

// Tính các giá trị trên trục Y
const yAxisTicks = computed(() => {
  const max = maxBorrowCount.value;
  const step = Math.ceil(max / 4);
  const ticks = [];
  for (let i = 4; i >= 0; i--) {
    ticks.push(i * step);
  }
  return ticks;
});

// Tính chiều cao của cột (max = 150px)
const getBarHeight = (count) => {
  if (maxBorrowCount.value === 0) return 0;
  return (count / maxBorrowCount.value) * 150;
};

// Cắt ngắn tên sách
const truncateName = (name) => {
  if (name.length > 12) {
    return name.substring(0, 10) + "...";
  }
  return name;
};

// Lấy dữ liệu thống kê
const fetchStatistics = async () => {
  isLoading.value = true;
  try {
    const response = await statisticsService.getBookBorrowCount(10);
    if (response.status === 200 && response.data) {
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

  // No14: Gọi API thống kê khi trang được load
  fetchStatistics();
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

/* No14: Styles cho phần thống kê */
.statistics-section {
  margin-top: 30px;
  padding-top: 20px;
  border-top: 1px solid #3e4451;
}

.statistics-section h3 {
  margin-bottom: 20px;
  font-weight: normal;
}

.chart-container {
  position: relative;
  padding: 20px 10px 40px 50px;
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
  margin-right: 10px;
  padding-bottom: 25px;
}

.y-tick {
  font-size: 12px;
  color: #888;
  text-align: right;
  width: 30px;
}

.bar-chart {
  display: flex;
  align-items: flex-end;
  gap: 20px;
  height: 150px;
  border-left: 1px solid #666;
  border-bottom: 1px solid #666;
  padding: 0 15px 0 10px;
}

.bar-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  min-width: 60px;
}

.bar {
  width: 50px;
  background: linear-gradient(180deg, #4a9eff 0%, #2196f3 100%);
  border-radius: 4px 4px 0 0;
  position: relative;
  min-height: 5px;
  transition: height 0.3s ease;
}

.bar:hover {
  background: linear-gradient(180deg, #64b5f6 0%, #42a5f5 100%);
}

.bar-value {
  position: absolute;
  top: -20px;
  left: 50%;
  transform: translateX(-50%);
  font-size: 12px;
  color: #fff;
  font-weight: bold;
}

.bar-label {
  margin-top: 8px;
  font-size: 11px;
  color: #aaa;
  text-align: center;
  max-width: 70px;
  word-wrap: break-word;
}

.chart-x-label {
  text-align: center;
  margin-top: 15px;
  font-size: 13px;
  color: #888;
}

.chart-y-label {
  position: absolute;
  left: 5px;
  top: 50%;
  transform: rotate(-90deg) translateX(-50%);
  font-size: 13px;
  color: #888;
  white-space: nowrap;
}

.loading-text,
.no-data-text {
  text-align: center;
  color: #888;
  padding: 40px 0;
}
</style>
