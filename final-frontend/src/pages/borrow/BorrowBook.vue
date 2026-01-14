<script setup>
/**
 * BorrowBook.vue - No11
 * Màn hình Mượn sách (Quy trình: Input -> Confirm -> Complete)
 */
import { ref, onMounted, computed } from "vue";
import { useRouter } from "vue-router";
import borrowService from "../../api/borrowService";
import HomeButton from "../../components/HomeButton.vue";

const router = useRouter();

// Steps: 'INPUT', 'CONFIRM', 'COMPLETE'
const step = ref("INPUT");

// Form data
const formData = ref({
  book_id: "",
  user_id: "",
  borrowed_date: "",
  return_plan_date: "",
});

// Dropdown data
const books = ref([]);
const users = ref([]);

// UI states
const loading = ref(false);
const loadingBooks = ref(false);
const loadingUsers = ref(false);
const errors = ref({});
const transactionId = ref(""); // Lưu mã phiếu để hiện ở màn hình complete

// Selected Names for Display in Confirm Step
const selectedBookName = ref("");
const selectedUserName = ref("");

// Load sách
const loadBooks = async () => {
  loadingBooks.value = true;
  try {
    const response = await borrowService.getAvailableBooks();
    if (response.status === 200) {
      books.value = response.data;
    }
  } catch (error) {
    console.error("Lỗi load sách:", error);
  } finally {
    loadingBooks.value = false;
  }
};

// Load users
const loadUsers = async () => {
  loadingUsers.value = true;
  try {
    const response = await borrowService.getEligibleUsers();
    if (response.status === 200) {
      users.value = response.data;
    }
  } catch (error) {
    console.error("Lỗi load users:", error);
  } finally {
    loadingUsers.value = false;
  }
};

// Validate
const validateForm = () => {
  errors.value = {};
  if (!formData.value.book_id) errors.value.book_id = "Hãy chọn sách";
  if (!formData.value.user_id) errors.value.user_id = "Hãy chọn người dùng";
  if (!formData.value.borrowed_date)
    errors.value.borrowed_date = "Hãy nhập ngày mượn";
  if (!formData.value.return_plan_date)
    errors.value.return_plan_date = "Hãy nhập ngày trả";

  if (formData.value.borrowed_date && formData.value.return_plan_date) {
    if (formData.value.return_plan_date <= formData.value.borrowed_date) {
      errors.value.return_plan_date = "Ngày trả phải sau ngày mượn";
    }
  }
  return Object.keys(errors.value).length === 0;
};

// Chuyển sang bước Confirm
const toConfirmStep = () => {
  if (!validateForm()) return;

  // Lấy tên để hiển thị
  const book = books.value.find((b) => b.id == formData.value.book_id);
  selectedBookName.value = book ? book.name : "";

  const user = users.value.find((u) => u.id == formData.value.user_id);
  selectedUserName.value = user ? user.name : "";

  step.value = "CONFIRM";
};

// Quay lại bước Input
const backToInput = () => {
  step.value = "INPUT";
};

// Xử lý Mượn sách (Gọi API)
const submitBorrow = async () => {
  loading.value = true;
  errors.value.submit = "";

  try {
    // Convert datetime-local format to MySQL DATETIME format
    const convertToMySQLDateTime = (datetimeLocal) => {
      if (!datetimeLocal) return "";
      // Input: YYYY-MM-DDTHH:MM
      // Output: YYYY-MM-DD HH:MM:SS
      return datetimeLocal.replace("T", " ") + ":00";
    };

    const response = await borrowService.borrowBook({
      book_id: parseInt(formData.value.book_id),
      user_id: parseInt(formData.value.user_id),
      borrowed_date: convertToMySQLDateTime(formData.value.borrowed_date),
      return_plan_date: convertToMySQLDateTime(formData.value.return_plan_date),
    });

    if (response.status === 200) {
      transactionId.value = response.data.transaction_id;
      step.value = "COMPLETE";

      // Reload danh sách sách (vì quantity đã thay đổi)
      loadBooks();
    }
  } catch (error) {
    errors.value.submit = error.message || "Có lỗi xảy ra khi mượn sách";
    // Nếu lỗi, có thể giữ ở màn hình Confirm để user thử lại hoặc back về sửa
  } finally {
    loading.value = false;
  }
};

// Reset để mượn tiếp
const resetProcess = () => {
  formData.value = {
    book_id: "",
    user_id: "",
    borrowed_date: "",
    return_plan_date: "",
  };
  step.value = "INPUT";
  errors.value = {};
};

// Helper format date display
const formatDate = (dateStr) => {
  if (!dateStr) return "";

  // Handle datetime-local format: YYYY-MM-DDTHH:MM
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

// Load data khi component mount
onMounted(() => {
  loadBooks();
  loadUsers();
});
</script>

<template>
  <div class="borrow-book-container">
    <div class="form-container">
      <!-- HEADER -->
      <div class="header-row" v-if="step !== 'COMPLETE'">
        <HomeButton />
        <h2 class="page-title">
          <span v-if="step === 'INPUT'">Mượn sách</span>
          <span v-else-if="step === 'CONFIRM'">Xác nhận mượn sách</span>
        </h2>
      </div>

      <div class="form-body">
        <!-- STEP 1: INPUT FORM -->
        <div v-if="step === 'INPUT'" class="input-step">
          <!-- Error Message global -->
          <div v-if="errors.submit" class="error-message-box">
            {{ errors.submit }}
          </div>

          <form @submit.prevent="toConfirmStep">
            <!-- Sách -->
            <div class="form-group">
              <label for="book_id">Sách</label>
              <div class="input-wrapper">
                <select
                  id="book_id"
                  v-model="formData.book_id"
                  class="form-control"
                  :class="{ 'is-invalid': errors.book_id }"
                  :disabled="loadingBooks"
                >
                  <option value="">-- Chọn sách --</option>
                  <option v-for="book in books" :key="book.id" :value="book.id">
                    {{ book.name }} (Còn: {{ book.quantity }})
                  </option>
                </select>
                <span v-if="errors.book_id" class="error-text">{{
                  errors.book_id
                }}</span>
              </div>
            </div>

            <!-- Người dùng -->
            <div class="form-group">
              <label for="user_id">Người dùng</label>
              <div class="input-wrapper">
                <select
                  id="user_id"
                  v-model="formData.user_id"
                  class="form-control"
                  :class="{ 'is-invalid': errors.user_id }"
                  :disabled="loadingUsers"
                >
                  <option value="">-- Chọn người dùng --</option>
                  <option v-for="user in users" :key="user.id" :value="user.id">
                    {{ user.name }} ({{ user.identity_code }}) -
                    {{ user.type_name }}
                  </option>
                </select>
                <span v-if="errors.user_id" class="error-text">{{
                  errors.user_id
                }}</span>
              </div>
            </div>

            <!-- Ngày mượn -->
            <div class="form-group">
              <label for="borrowed_date">Từ ngày</label>
              <div class="input-wrapper">
                <input
                  type="datetime-local"
                  id="borrowed_date"
                  v-model="formData.borrowed_date"
                  class="form-control date-input"
                  :class="{ 'is-invalid': errors.borrowed_date }"
                />
                <span v-if="errors.borrowed_date" class="error-text">{{
                  errors.borrowed_date
                }}</span>
              </div>
            </div>

            <!-- Ngày trả -->
            <div class="form-group">
              <label for="return_plan_date">Đến ngày</label>
              <div class="input-wrapper">
                <input
                  type="datetime-local"
                  id="return_plan_date"
                  v-model="formData.return_plan_date"
                  class="form-control date-input"
                  :class="{ 'is-invalid': errors.return_plan_date }"
                />
                <span v-if="errors.return_plan_date" class="error-text">{{
                  errors.return_plan_date
                }}</span>
              </div>
            </div>

            <!-- Buttons -->
            <div class="form-actions">
              <button type="submit" class="btn btn-primary" :disabled="loading">
                Mượn sách
              </button>
            </div>
          </form>
        </div>

        <!-- STEP 2: CONFIRM SCREEN -->
        <div v-else-if="step === 'CONFIRM'" class="confirm-step">
          <div v-if="errors.submit" class="error-message-box">
            {{ errors.submit }}
          </div>

          <div class="confirm-group">
            <label>Sách</label>
            <div class="confirm-value">{{ selectedBookName }}</div>
          </div>

          <div class="confirm-group">
            <label>Người dùng</label>
            <div class="confirm-value">{{ selectedUserName }}</div>
          </div>

          <div class="confirm-group">
            <label>Từ ngày</label>
            <div class="confirm-value">
              {{ formatDate(formData.borrowed_date) }}
            </div>
          </div>

          <div class="confirm-group">
            <label>Đến ngày</label>
            <div class="confirm-value">
              {{ formatDate(formData.return_plan_date) }}
            </div>
          </div>

          <div class="form-actions">
            <button
              type="button"
              class="btn btn-secondary"
              @click="backToInput"
              :disabled="loading"
            >
              Sửa lại
            </button>
            <button
              type="button"
              class="btn btn-primary"
              @click="submitBorrow"
              :disabled="loading"
            >
              {{ loading ? "Đang xử lý..." : "Xác nhận" }}
            </button>
          </div>
        </div>

        <!-- STEP 3: COMPLETE SCREEN -->
        <div v-else-if="step === 'COMPLETE'" class="complete-step">
          <div class="success-icon">✓</div>
          <p class="success-text">Mượn sách thành công!</p>

          <div class="form-actions">
            <button
              type="button"
              class="btn btn-primary btn-complete"
              @click="router.push('/')"
            >
              Trở về trang chủ
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.borrow-book-container {
  padding: 40px 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  min-height: 100vh;
  background-color: #ffffff;
}

.form-container {
  width: 100%;
  max-width: 700px;
  background: white;
  border: 2px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  border-radius: 4px;
}

.header-row {
  background: #f5f5f5;
  padding: 20px 30px;
  border-bottom: 2px solid #e0e0e0;
  display: flex;
  align-items: center;
  gap: 20px;
}

.page-title {
  flex: 1;
  font-size: 24px;
  font-weight: 600;
  color: #333;
  margin: 0;
  text-align: center;
}

.form-body {
  padding: 30px;
}

/* INPUT STYLES */
.form-group {
  display: grid;
  grid-template-columns: 120px 1fr;
  gap: 20px;
  margin-bottom: 20px;
  align-items: start;
}

.form-group label {
  font-weight: 600;
  color: #333;
  padding-top: 8px;
  text-align: left;
}

.input-wrapper {
  display: flex;
  flex-direction: column;
  width: 100%;
}

.form-control {
  width: 100%;
  padding: 10px 15px;
  border: 1px solid #d0d0d0;
  background: #f8f8f8;
  font-size: 14px;
  color: #333;
  border-radius: 2px;
}

.date-input {
  width: 390px;
}

.form-control:focus {
  outline: none;
  border-color: #4285f4;
  background: white;
}

.form-control.is-invalid {
  border-color: #d32f2f;
}

.error-text {
  color: #d32f2f;
  font-size: 12px;
  margin-top: 5px;
}

.hint {
  color: #666;
  font-size: 11px;
  margin-top: 4px;
  font-style: italic;
}

/* CONFIRM STYLES */
.confirm-group {
  display: grid;
  grid-template-columns: 120px 1fr;
  gap: 20px;
  margin-bottom: 20px;
  align-items: center;
}

.confirm-group label {
  font-weight: 600;
  color: #333;
  text-align: left;
}

.confirm-value {
  padding: 10px 15px;
  border: 1px solid #ccc;
  background: #e8f0fe; /* Light blue background for read-only */
  border-radius: 3px;
  font-size: 14px;
  color: #333;
  min-height: 20px;
  text-align: left;
  display: flex;
  align-items: center;
}

/* COMPLETE STYLES */
.complete-step {
  text-align: center;
  padding: 20px 0;
}

.success-icon {
  width: 80px;
  height: 80px;
  background: #4caf50;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 48px;
  margin: 0 auto 30px;
  font-weight: bold;
}

.success-text {
  font-size: 24px;
  font-weight: 500;
  color: #333;
  margin-bottom: 30px;
}

.transaction-info {
  font-size: 15px;
  color: #555;
  margin-bottom: 30px;
}

/* BUTTONS */
.form-actions {
  margin-top: 30px;
  text-align: center;
}

.btn {
  border: none;
  padding: 10px 40px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  border-radius: 4px;
  transition: background 0.3s;
}

.btn-complete {
  padding: 12px 50px;
  border-radius: 2px;
}

.btn-primary {
  background: #4285f4;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #3367d6;
}

.btn-primary:disabled {
  background: #a0c3ff;
  cursor: not-allowed;
}

.btn-secondary {
  background: #4285f4;
  color: white;
  margin-right: 15px;
}

.btn-secondary:hover {
  background: #3367d6;
}

/* Alert Boxes */
.error-message-box {
  background-color: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
  padding: 15px;
  margin-bottom: 20px;
  border-radius: 4px;
}
</style>
