<template>
  <div class="book-create-container">
    <!-- INPUT SCREEN -->
    <div v-if="currentStep === 1" class="form-container">
      <div class="header-row">
        <HomeButton />
        <h2 class="page-title">Đăng ký sách</h2>
      </div>

      <form @submit.prevent="goToConfirm" class="book-form">
        <!-- Tên sách -->
        <div class="form-group">
          <label for="name">Tên sách</label>
          <input
            type="text"
            id="name"
            v-model="formData.name"
            class="form-control"
            :class="{ 'is-invalid': errors.name }"
            maxlength="100"
          />
          <span v-if="errors.name" class="error-message">{{
            errors.name
          }}</span>
        </div>

        <!-- Thể loại -->
        <div class="form-group">
          <label for="category">Thể loại</label>
          <select
            id="category"
            v-model="formData.category"
            class="form-control"
            :class="{ 'is-invalid': errors.category }"
          >
            <option value="">-- Chọn thể loại --</option>
            <option value="Khoa học">Khoa học</option>
            <option value="Tiểu thuyết">Tiểu thuyết</option>
            <option value="Manga">Manga</option>
            <option value="Sách giáo khóa">Sách giáo khóa</option>
          </select>
          <span v-if="errors.category" class="error-message">{{
            errors.category
          }}</span>
        </div>

        <!-- Tác giả -->
        <div class="form-group">
          <label for="author">Tác giả</label>
          <input
            type="text"
            id="author"
            v-model="formData.author"
            class="form-control"
            :class="{ 'is-invalid': errors.author }"
            maxlength="250"
          />
          <span v-if="errors.author" class="error-message">{{
            errors.author
          }}</span>
        </div>

        <!-- Số lượng -->
        <div class="form-group">
          <label for="quantity">Số lượng</label>
          <input
            type="number"
            id="quantity"
            v-model="formData.quantity"
            class="form-control"
            :class="{ 'is-invalid': errors.quantity }"
            maxlength="2"
          />
          <span v-if="errors.quantity" class="error-message">{{
            errors.quantity
          }}</span>
        </div>

        <!-- Mô tả chi tiết -->
        <div class="form-group">
          <label for="description">Mô tả chi tiết</label>
          <textarea
            id="description"
            v-model="formData.description"
            class="form-control"
            :class="{ 'is-invalid': errors.description }"
            rows="5"
            maxlength="1000"
          ></textarea>
          <span v-if="errors.description" class="error-message">{{
            errors.description
          }}</span>
        </div>

        <!-- Avatar -->
        <div class="form-group">
          <label for="avatar">Avatar</label>
          <div class="file-input-wrapper">
            <input
              type="text"
              class="file-display"
              :value="formData.avatar ? formData.avatar.name : 'No file chosen'"
              readonly
            />
            <label for="avatar" class="file-browse-btn">Browse</label>
            <input
              type="file"
              id="avatar"
              @change="handleFileChange"
              class="file-input-hidden"
              :class="{ 'is-invalid': errors.avatar }"
              accept="image/*"
            />
          </div>
          <span v-if="errors.avatar" class="error-message">{{
            errors.avatar
          }}</span>
        </div>

        <!-- Buttons -->
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Xác nhận</button>
        </div>
      </form>
    </div>

    <!-- CONFIRM SCREEN -->
    <div v-if="currentStep === 2" class="confirm-container">
      <div class="header-row">
        <HomeButton />
        <h2 class="page-title">Xác nhận đăng ký</h2>
      </div>

      <div class="confirm-view">
        <!-- Tên sách -->
        <div class="confirm-group">
          <label class="confirm-label">Tên sách</label>
          <div class="confirm-value">{{ formData.name }}</div>
        </div>

        <!-- Thể loại -->
        <div class="confirm-group">
          <label class="confirm-label">Thể loại</label>
          <div class="confirm-value">
            {{ getCategoryName(formData.category) }}
          </div>
        </div>

        <!-- Tác giả -->
        <div class="confirm-group">
          <label class="confirm-label">Tác giả</label>
          <div class="confirm-value">{{ formData.author }}</div>
        </div>

        <!-- Số lượng -->
        <div class="confirm-group">
          <label class="confirm-label">Số lượng</label>
          <div class="confirm-value">{{ formData.quantity }}</div>
        </div>

        <!-- Mô tả chi tiết -->
        <div class="confirm-group">
          <label class="confirm-label">Mô tả chi tiết</label>
          <div class="confirm-value confirm-description">
            {{ formData.description || "(Không có)" }}
          </div>
        </div>

        <!-- Avatar -->
        <div class="confirm-group" v-if="imagePreview">
          <label class="confirm-label">Avatar</label>
          <div class="confirm-avatar">
            <div class="avatar-box">
              <img :src="imagePreview" alt="Book Avatar" />
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="confirm-actions">
          <button @click="goBackToInput" class="action-button edit-button">
            Sửa lại
          </button>
          <button
            @click="handleSubmit"
            class="action-button register-button"
            :disabled="isSubmitting"
          >
            {{ isSubmitting ? "Đang xử lý..." : "Đăng ký" }}
          </button>
        </div>
      </div>
    </div>

    <!-- COMPLETE SCREEN -->
    <div v-if="currentStep === 3" class="complete-container">
      <div class="success-icon">✓</div>
      <h2 class="success-message">Bạn đã đăng ký thành công sách.</h2>
      <button @click="goToHome" class="btn btn-primary">
        Trở về trang chủ
      </button>
    </div>

    <!-- Toast notification -->
    <div v-if="notification.show" :class="['notification', notification.type]">
      {{ notification.message }}
    </div>
  </div>
</template>

<script>
import { ref, reactive } from "vue";
import bookService from "../../api/bookService";
import HomeButton from "../../components/HomeButton.vue";

export default {
  name: "BookCreate",
  components: { HomeButton },
  setup() {
    const currentStep = ref(1);

    const formData = reactive({
      name: "",
      category: "",
      author: "",
      quantity: 0,
      avatar: null,
      description: "",
    });

    const errors = reactive({
      name: "",
      category: "",
      author: "",
      quantity: "",
      description: "",
      avatar: "",
    });

    const isSubmitting = ref(false);
    const imagePreview = ref(null);

    // Mapping giữa tên hiển thị và code
    const categoryMapping = {
      "Khoa học": "KHTN",
      "Tiểu thuyết": "VH",
      Manga: "MANGA",
      "Sách giáo khóa": "SGK",
    };

    const notification = reactive({
      show: false,
      message: "",
      type: "success",
    });

    const getCategoryName = (displayName) => {
      return displayName; // Hiển thị nguyên tên
    };

    const getCodeFromName = (displayName) => {
      return categoryMapping[displayName] || displayName;
    };

    const validateForm = () => {
      let isValid = true;
      errors.name = "";
      errors.category = "";
      errors.author = "";
      errors.quantity = "";
      errors.description = "";
      errors.avatar = "";

      if (!formData.name.trim()) {
        errors.name = "Hãy nhập tên sách.";
        isValid = false;
      } else if (formData.name.length > 100) {
        errors.name = "Không nhập quá 100 ký tự";
        isValid = false;
      }

      if (!formData.category) {
        errors.category = "Hãy chọn thể loại";
        isValid = false;
      }

      if (!formData.author.trim()) {
        errors.author = "Hãy nhập tên tác giả";
        isValid = false;
      } else if (formData.author.length > 250) {
        errors.author = "Không nhập quá 250 ký tự";
        isValid = false;
      }

      if (!formData.quantity || formData.quantity.toString().trim() === "") {
        errors.quantity = "Hãy nhập số lượng";
        isValid = false;
      } else if (!/^\d{1,2}$/.test(formData.quantity.toString())) {
        errors.quantity = "Hãy nhập số lượng ít hơn hoặc bằng 2 chữ số";
        isValid = false;
      }

      if (!formData.description.trim()) {
        errors.description = "Hãy nhập mô tả chi tiết";
        isValid = false;
      } else if (formData.description.length > 1000) {
        errors.description = "Không nhập quá 1000 ký tự";
        isValid = false;
      }

      if (!formData.avatar) {
        errors.avatar = "Hãy chọn avatar";
        isValid = false;
      }

      return isValid;
    };

    const handleFileChange = (event) => {
      const file = event.target.files[0];
      if (file) {
        if (file.size > 5 * 1024 * 1024) {
          showNotification("File ảnh không được vượt quá 5MB", "error");
          event.target.value = "";
          return;
        }

        const allowedTypes = [
          "image/jpeg",
          "image/png",
          "image/jpg",
          "image/gif",
        ];
        if (!allowedTypes.includes(file.type)) {
          showNotification("Chỉ chấp nhận file ảnh JPG, PNG, GIF", "error");
          event.target.value = "";
          return;
        }

        formData.avatar = file;

        const reader = new FileReader();
        reader.onload = (e) => {
          imagePreview.value = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    };

    const showNotification = (message, type = "success") => {
      notification.message = message;
      notification.type = type;
      notification.show = true;

      setTimeout(() => {
        notification.show = false;
      }, 3000);
    };

    const goToConfirm = () => {
      if (!validateForm()) {
        return;
      }
      currentStep.value = 2;
      window.scrollTo(0, 0);
    };

    const goBackToInput = () => {
      currentStep.value = 1;
      window.scrollTo(0, 0);
    };

    const handleSubmit = async () => {
      isSubmitting.value = true;

      try {
        const formDataToSend = new FormData();
        formDataToSend.append("name", formData.name.trim());
        formDataToSend.append("category", getCodeFromName(formData.category));
        formDataToSend.append("author", formData.author.trim());
        formDataToSend.append("quantity", formData.quantity);
        formDataToSend.append("description", formData.description.trim());

        if (formData.avatar) {
          formDataToSend.append("avatar", formData.avatar);
        }

        const response = await bookService.createBook(formDataToSend);

        if (response.status === 201) {
          currentStep.value = 3;
          window.scrollTo(0, 0);
        } else {
          throw new Error(response.message);
        }
      } catch (error) {
        showNotification(error.message || "Lỗi kết nối server", "error");
        currentStep.value = 1;
      } finally {
        isSubmitting.value = false;
      }
    };

    const resetAndAddNew = () => {
      formData.name = "";
      formData.category = "";
      formData.author = "";
      formData.quantity = 0;
      formData.avatar = null;
      formData.description = "";

      errors.name = "";
      errors.category = "";
      errors.author = "";
      errors.quantity = "";
      errors.description = "";
      errors.avatar = "";

      imagePreview.value = null;
      currentStep.value = 1;
      window.scrollTo(0, 0);
    };

    const goToHome = () => {
      window.location.href = "/";
    };

    return {
      currentStep,
      formData,
      errors,
      isSubmitting,
      imagePreview,
      notification,
      getCategoryName,
      getCodeFromName,
      handleFileChange,
      goToConfirm,
      goBackToInput,
      handleSubmit,
      goToHome,
    };
  },
};
</script>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* CONTAINER */
.book-create-container {
  min-height: 100vh;
  background: #ffffff;
  padding: 40px 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

/* FORM WRAPPER */
.form-container,
.confirm-container,
.complete-container {
  width: 100%;
  max-width: 700px;
  background: white;
  border: 2px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* HEADER */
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

/* FORM BODY */
.book-form,
.complete-container {
  padding: 30px;
}

/* FORM ROW */
.form-group {
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 20px;
  margin-bottom: 20px;
  align-items: start;
}

.form-group label {
  font-weight: 500;
  color: #333;
  padding-top: 0;
  text-align: left;
}

/* INPUT */
.form-control {
  width: 100%;
  padding: 10px 15px;
  border: 1px solid #d0d0d0;
  background: #f8f8f8;
  font-size: 14px;
  color: #333;
  font-family: inherit;
}

.form-control:focus {
  outline: none;
  border-color: #4285f4;
  background: white;
}

.form-control.is-invalid {
  border-color: #d32f2f;
}

/* SMALL INPUT (SỐ LƯỢNG) */
#quantity {
  max-width: 150px;
}

/* TEXTAREA */
textarea.form-control {
  resize: vertical;
}

/* ERROR */
.error-message {
  display: block;
  color: #d32f2f;
  font-size: 12px;
  margin-top: 5px;
  grid-column: 2;
}

/* FILE INPUT */
.file-input-wrapper {
  display: flex;
  border: 1px solid #d0d0d0;
  background: #f8f8f8;
  max-width: 400px;
}

.file-display {
  flex: 1;
  padding: 10px 15px;
  border: none;
  background: transparent;
  font-size: 14px;
  color: #666;
  font-family: inherit;
  outline: none;
}

.file-browse-btn {
  background: #6c9bd1;
  color: white !important;
  padding: 10px 20px;
  border: none;
  cursor: pointer;
  font-size: 14px;
  font-family: inherit;
  display: flex;
  align-items: center;
  justify-content: center;
  min-width: 80px;
}

.file-browse-btn:hover {
  background: #5a87c4;
}

.file-input-hidden {
  display: none;
}

/* ACTION BUTTONS */
.form-actions {
  margin-top: 40px;
  text-align: center;
}

.btn {
  border: none;
  padding: 12px 50px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  border-radius: 2px;
  transition: background 0.3s;
}

.btn-primary {
  background: #4285f4;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background: #3367d6;
}

.btn-primary:disabled {
  background: #9e9e9e;
  cursor: not-allowed;
}

.btn-link {
  display: inline-block;
  padding: 12px 40px;
  color: #4285f4;
  text-decoration: none;
  border: 2px solid #4285f4;
  border-radius: 2px;
  font-weight: 500;
  transition: all 0.3s;
}

.btn-link:hover {
  background: #4285f4;
  color: white;
}

/* CONFIRM VIEW STYLES */
.confirm-view {
  padding: 30px;
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 15px 20px;
  align-items: start;
}

.confirm-group {
  display: contents;
}

.confirm-label {
  font-weight: 500;
  color: #333;
  padding-top: 10px;
  text-align: left;
}

.confirm-value {
  width: 100%;
  padding: 8px 12px;
  background-color: #e8f4f8;
  border: 1px solid #ccc;
  border-radius: 3px;
  font-size: 14px;
  min-height: 20px;
  display: flex;
  align-items: center;
}

.confirm-description {
  min-height: 120px;
  align-items: flex-start;
  white-space: pre-wrap;
}

.confirm-avatar {
  display: flex;
  align-items: center;
}

.avatar-box {
  width: 150px;
  height: 150px;
  background-color: #4a90a4;
  border: 1px solid #ccc;
  border-radius: 4px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: bold;
  font-size: 18px;
  overflow: hidden;
  align-self: flex-start;
}

.avatar-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.confirm-actions {
  grid-column: 1 / -1;
  display: flex;
  justify-content: center;
  gap: 20px;
  margin-top: 30px;
}

.action-button {
  padding: 12px 40px;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.3s;
}

.edit-button {
  background-color: #3b6fb4;
  color: white;
}

.edit-button:hover {
  background-color: #2d5a92;
}

.register-button {
  background-color: #3b6fb4;
  color: white;
}

.register-button:hover:not(:disabled) {
  background-color: #2d5a92;
}

.register-button:disabled {
  background-color: #999;
  cursor: not-allowed;
}

/* COMPLETE VIEW */
.complete-container {
  text-align: center;
  padding: 60px 30px;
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
}

.success-message {
  font-size: 24px;
  color: #333;
  margin-bottom: 30px;
  font-weight: 500;
}

/* NOTIFICATION */
.notification {
  position: fixed;
  top: 20px;
  right: 20px;
  padding: 15px 25px;
  border-radius: 4px;
  color: white;
  font-size: 14px;
  z-index: 1000;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.notification.success {
  background: #4caf50;
}

.notification.error {
  background: #f44336;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .form-group,
  .confirm-view {
    grid-template-columns: 1fr;
    gap: 10px;
  }

  .form-group label,
  .confirm-label {
    padding-top: 0;
  }

  .error-message {
    grid-column: 1;
  }

  .complete-actions {
    flex-direction: column;
  }

  .confirm-actions {
    flex-direction: column;
  }
}
</style>
