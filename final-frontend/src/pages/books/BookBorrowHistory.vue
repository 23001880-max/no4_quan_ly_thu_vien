<template>
  <div class="page">
    <div class="header-row">
      <HomeButton />
      <h2 class="title">Lịch sử mượn sách</h2>
    </div>

    <div class="filters-wrap">
      <div class="filters">
        <div class="filter-row">
          <label class="filter-label">Sách</label>
          <select v-model="filters.book_id" class="filter-control">
            <option value="">-- Tất cả --</option>
            <option v-for="book in bookOptions" :key="book.id" :value="book.id">
              {{ book.name }}
            </option>
          </select>
        </div>

        <div class="filter-row">
          <label class="filter-label">Người dùng</label>
          <select v-model="filters.user_id" class="filter-control">
            <option value="">-- Tất cả --</option>
            <option v-for="user in userOptions" :key="user.id" :value="user.id">
              {{ user.name }} ({{ user.identity_code }})
            </option>
          </select>
        </div>

        <div class="filter-actions">
          <button
            @click="resetForm"
            class="btn btn-secondary"
            :disabled="loading"
          >
            Reset
          </button>
          <button
            @click="searchHistory"
            class="btn btn-primary"
            :disabled="loading"
          >
            {{ loading ? "Đang tải..." : "Tìm kiếm" }}
          </button>
        </div>
      </div>
    </div>

    <div class="found">
      Số bản ghi tìm thấy: <b>{{ results.length }}</b>
    </div>

    <div class="panel">
      <table class="table">
        <thead>
          <tr>
            <th style="width: 60px">No</th>
            <th style="width: 200px">Tên sách</th>
            <th style="width: 100px">Số lần mượn</th>
            <th style="width: 280px">Thời gian dự kiến mượn</th>
            <th style="width: 160px">Thời điểm trả</th>
            <th>Người mượn</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="(item, index) in results" :key="item.key">
            <td class="center">{{ index + 1 }}</td>
            <td>{{ item.book_name }}</td>
            <td class="center">{{ item.borrow_count }}</td>
            <td>
              <div
                v-for="(detail, i) in item.borrow_details"
                :key="i"
                class="range-line"
              >
                {{ detail.time_range }}
              </div>
            </td>
            <td class="center">
              <div
                v-for="(detail, i) in item.borrow_details"
                :key="i"
                class="range-line"
              >
                {{ detail.return_date }}
              </div>
            </td>
            <td>
              <div
                v-for="(detail, i) in item.borrow_details"
                :key="i"
                class="user-line"
              >
                {{ detail.user }}
              </div>
            </td>
          </tr>

          <tr v-if="!loading && results.length === 0 && searched">
            <td colspan="6" class="empty">Không tìm thấy kết quả</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="error" class="error">{{ error }}</div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";
import bookService from "../../api/bookService";
import userService from "../../api/userService";
import HomeButton from "../../components/HomeButton.vue";

// Debug mode (set false khi deploy)
const debugMode = ref(true);

// State
const bookOptions = ref([]);
const userOptions = ref([]);
const filters = ref({
  book_id: "",
  user_id: "",
});
const rawResults = ref([]);
const loading = ref(false);
const error = ref("");
const searched = ref(false);

// Computed: Group chỉ theo book (không theo user)
const results = computed(() => {
  const map = new Map();

  for (const it of rawResults.value) {
    const bookId = String(it.book_id ?? "unknown");
    const bookName = it.book_name || "(Không tên)";
    const userName = it.user_name || "Unknown";
    const userCode = it.user_code || "";
    const userDisplay = userCode ? `${userName} (${userCode})` : userName;
    const key = bookId; // Chỉ dùng book_id làm key

    if (!map.has(key)) {
      map.set(key, {
        key,
        book_id: bookId,
        book_name: bookName,
        borrow_count: 0, // Tổng số lần mượn
        borrow_details: [], // Mảng chứa thông tin từng lần mượn
      });
    }

    const row = map.get(key);

    // Thêm thông tin chi tiết của lần mượn này
    row.borrow_details.push({
      user: userDisplay,
      time_range: `${formatDate(it.borrowed_date)} ~ ${formatDate(
        it.return_plan_date
      )}`,
      return_date: it.return_actual_date
        ? formatDate(it.return_actual_date)
        : "-",
    });

    row.borrow_count += 1; // Tăng tổng số lần mượn
  }

  return Array.from(map.values());
});

// Methods
const loadSearchOptions = async () => {
  console.log("🔍 [No12] Loading search options...");

  try {
    // Sử dụng userService.getHistoryMeta() giống như UserBorrowHistory
    const response = await userService.getHistoryMeta();
    console.log("✅ [No12] API Response:", response);

    // Kiểm tra cấu trúc response
    const data = response?.data?.data || {};
    bookOptions.value = data.books || [];
    userOptions.value = data.users || [];

    console.log("📚 [No12] Books loaded:", bookOptions.value.length);
    console.log("👥 [No12] Users loaded:", userOptions.value.length);

    // Log chi tiết để debug
    if (userOptions.value.length > 0) {
      console.log("👤 [No12] Sample user:", userOptions.value[0]);
    }

    // Nếu vẫn empty, log chi tiết
    if (bookOptions.value.length === 0) {
      console.warn("⚠️ [No12] No books in response:", data);
    }
    if (userOptions.value.length === 0) {
      console.warn("⚠️ [No12] No users in response:", data);
    }
  } catch (err) {
    console.error("❌ [No12] Load Error:", err);
    error.value =
      "Không thể tải dữ liệu form: " + (err.message || "Unknown error");
  }
};

const searchHistory = async () => {
  console.log("🔎 [No12] Search clicked with filters:", filters.value);

  // Validate: phải chọn ít nhất 1 điều kiện
  if (!filters.value.book_id && !filters.value.user_id) {
    error.value = "Vui lòng chọn ít nhất Sách hoặc Người dùng";
    console.warn("⚠️ [No12] No filter selected");
    return;
  }

  loading.value = true;
  error.value = "";
  searched.value = true;

  try {
    const response = await bookService.searchBorrowHistory({
      ...filters.value,
      page: 1, // Reset về page 1 khi search mới
    });

    console.log("✅ [No12] Search Response:", response);

    rawResults.value = response.data.items || [];

    console.log("📊 [No12] Raw results count:", rawResults.value.length);
    console.log("📊 [No12] Grouped results count:", results.value.length);
  } catch (err) {
    console.error("❌ [No12] Search Error:", err);
    error.value = err.message || "Lỗi tìm kiếm";
    rawResults.value = [];
  } finally {
    loading.value = false;
  }
};

const resetForm = () => {
  console.log("🔄 [No12] Resetting form");
  filters.value = {
    book_id: "",
    user_id: "",
  };
  rawResults.value = [];
  error.value = "";
  searched.value = false;
};

const formatDate = (dateStr) => {
  if (!dateStr) return "-";

  // Handle datetime format: YYYY-MM-DD HH:MM:SS or YYYY-MM-DDTHH:MM:SS
  const date = new Date(dateStr);

  if (isNaN(date.getTime())) {
    // Fallback for old date-only format
    const [year, month, day] = dateStr.split("-");
    return `${day}/${month}/${year}`;
  }

  // Format: HH:mm DD/MM/YYYY
  const hours = String(date.getHours()).padStart(2, "0");
  const minutes = String(date.getMinutes()).padStart(2, "0");
  const day = String(date.getDate()).padStart(2, "0");
  const month = String(date.getMonth() + 1).padStart(2, "0");
  const year = date.getFullYear();

  return `${hours}:${minutes} ${day}/${month}/${year}`;
};

// Lifecycle
onMounted(async () => {
  console.log("🚀 [No12] Component mounted");
  await loadSearchOptions();
  // Không tự động tải - yêu cầu người dùng chọn bộ lọc
  console.log("✅ [No12] Component ready");
});
</script>

<style scoped>
.page {
  padding: 28px;
  background: #ffffff;
  min-height: 100vh;
  color: #111;
}
.header-row {
  display: flex;
  align-items: center;
  gap: 20px;
  margin-bottom: 20px;
}
.title {
  flex: 1;
  text-align: center;
  margin: 0;
  font-weight: 700;
}

.filters-wrap {
  display: flex;
  justify-content: center;
  margin-bottom: 14px;
}
.filters {
  width: 480px;
  display: grid;
  gap: 12px;
}
.filter-row {
  display: grid;
  grid-template-columns: 120px 1fr;
  gap: 10px;
  align-items: center;
}
.filter-label {
  text-align: right;
  font-weight: 600;
}

.filter-control {
  height: 36px;
  border: 1px solid #c9c9c9;
  background: #e8f0fe;
  border-radius: 1px;
  padding: 0 10px;
  color: #000;
}
.filter-control option[value=""] {
  color: #000;
}

.filter-actions {
  display: flex;
  justify-content: center;
  gap: 18px;
  margin-top: 4px;
}

.found {
  text-align: left;
  margin: 8px 0 10px;
  font-size: 14px;
}

.panel {
  background: #fff;
  border: 1px solid #d0d0d0;
}
.table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}
.table th,
.table td {
  border: 1px solid #bdbdbd;
  padding: 10px;
  vertical-align: top;
}
.table th {
  text-align: center;
  font-weight: 700;
  background: #fff;
}

.center {
  text-align: center;
}
.text-muted {
  color: #666;
  font-size: 12px;
}
.range-line {
  line-height: 1.35;
}
.user-line {
  line-height: 1.35;
  padding: 2px 0;
}
.empty {
  text-align: center;
  padding: 14px;
  color: #666;
}

.btn {
  border: none;
  border-radius: 6px;
  padding: 12px 34px;
  font-weight: 700;
  cursor: pointer;
}
.btn-primary {
  background: #3b6fb4;
  color: #fff;
}
.btn-secondary {
  background: #4b79b9;
  color: #fff;
}
.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.error {
  margin-top: 14px;
  color: #b00020;
  text-align: center;
  font-weight: 700;
}
</style>
