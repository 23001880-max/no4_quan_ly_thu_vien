<template>
  <div class="page">
    <div class="header-row">
      <HomeButton />
      <h2 class="title">Lịch sử mượn người dùng</h2>
    </div>

    <div class="filters-wrap">
      <div class="filters">
        <div class="filter-row">
          <label class="filter-label">Sách</label>
          <select v-model="selectedBookId" class="filter-control">
            <option value="">-- Tất cả --</option>
            <option v-for="b in books" :key="b.id" :value="String(b.id)">
              {{ b.name }}
            </option>
          </select>
        </div>

        <div class="filter-row">
          <label class="filter-label">Người dùng</label>
          <select v-model="selectedUserId" class="filter-control">
            <option value="">-- Tất cả --</option>
            <option v-for="u in users" :key="u.id" :value="String(u.id)">
              {{ u.name }} ({{ u.identity_code }})
            </option>
          </select>
        </div>

        <div class="filter-actions">
          <button
            class="btn btn-secondary"
            @click="handleReset"
            :disabled="loading"
          >
            Reset
          </button>
          <button
            class="btn btn-primary"
            @click="handleSearch"
            :disabled="loading"
          >
            {{ loading ? "Đang tải..." : "Tìm kiếm" }}
          </button>
        </div>
      </div>
    </div>

    <div class="found">
      Số bản ghi tìm thấy: <b>{{ totalFound }}</b>
    </div>

    <div class="panel">
      <table class="table">
        <thead>
          <tr>
            <th style="width: 60px">No</th>
            <th style="width: 220px">Người dùng</th>
            <th style="width: 140px">Số lần mượn</th>
            <th style="width: 280px">Thời gian dự kiến mượn</th>
            <th style="width: 160px">Thời điểm trả</th>
            <th>Tên sách</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="(row, idx) in combinedRows" :key="row.key">
            <td class="center">{{ idx + 1 }}</td>
            <td>{{ row.user_name }}</td>
            <td class="center">{{ row.count }}</td>
            <td>
              <div
                v-for="(detail, i) in row.borrow_details"
                :key="i"
                class="range-line"
              >
                {{ detail.time_range }}
              </div>
            </td>
            <td class="center">
              <div
                v-for="(detail, i) in row.borrow_details"
                :key="i"
                class="range-line"
              >
                {{ detail.return_date }}
              </div>
            </td>
            <td>
              <div
                v-for="(detail, i) in row.borrow_details"
                :key="i"
                class="book-line"
              >
                {{ detail.book }}
              </div>
            </td>
          </tr>

          <tr v-if="!loading && combinedRows.length === 0 && searched">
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
import userService from "../../api/userService";
import HomeButton from "../../components/HomeButton.vue";

const loading = ref(false);
const error = ref("");
const searched = ref(false);

const rawItems = ref([]);
const total = ref(0);

const books = ref([]);
const users = ref([]);

const selectedBookId = ref("");
const selectedUserId = ref("");

const totalFound = computed(() => total.value || rawItems.value.length);

// Group chỉ theo user (không theo book)
const combinedRows = computed(() => {
  const map = new Map();

  for (const it of rawItems.value) {
    const uid = String(it.user_id ?? "unknown");
    const uname = it.user_name || "Unknown";
    const book = it.book_name || "(Không tên)";
    const key = uid; // Chỉ dùng user_id làm key

    if (!map.has(key)) {
      map.set(key, {
        key,
        user_id: uid,
        user_name: uname,
        count: 0, // Tổng số lần mượn
        borrow_details: [], // Mảng chứa thông tin từng lần mượn
      });
    }

    const row = map.get(key);

    // Thêm thông tin chi tiết của lần mượn này
    row.borrow_details.push({
      book: book,
      time_range: `${formatDateTime(it.borrowed_date)} ~ ${formatDateTime(
        it.return_plan_date
      )}`,
      return_date: it.return_actual_date
        ? formatDateTime(it.return_actual_date)
        : "-",
    });

    row.count += 1; // Tăng tổng số lần mượn
  }

  return Array.from(map.values());
});

// Helper function to format datetime
const formatDateTime = (dateStr) => {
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

async function loadMeta() {
  const res = await userService.getHistoryMeta();
  const data = res?.data?.data || {};
  books.value = data.books || [];
  users.value = data.users || [];
}

async function fetchData() {
  loading.value = true;
  error.value = "";
  try {
    const res = await userService.getUserBorrowHistory({
      book_id: selectedBookId.value || "",
      user_id: selectedUserId.value || "",
    });

    const data = res?.data?.data; // { items, total }
    rawItems.value = data?.items || [];
    total.value = data?.total ?? rawItems.value.length;
  } catch (e) {
    rawItems.value = [];
    total.value = 0;
    error.value = e?.message || "Không tải được dữ liệu";
  } finally {
    loading.value = false;
  }
}

function handleReset() {
  selectedBookId.value = "";
  selectedUserId.value = "";
  rawItems.value = [];
  total.value = 0;
  error.value = "";
  searched.value = false;
}

function handleSearch() {
  searched.value = true;
  fetchData();
}

onMounted(async () => {
  await loadMeta();
  // Tự động tải tất cả lịch sử khi vào trang
  await fetchData();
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
.range-line {
  line-height: 1.35;
}
.book-line {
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
