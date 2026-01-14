<template>
  <div class="book-edit-container">
    <!-- INPUT SCREEN -->
    <div v-if="currentStep === 'input'" class="form-container">
      <div class="header-row">
        <HomeButton />
        <h2 class="page-title">Sửa Sách</h2>
      </div>

      <form @submit.prevent="handleSubmit" class="book-form">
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

          <!-- Preview current avatar -->
          <div v-if="currentAvatar" class="avatar-preview">
            <p>Avatar hiện tại:</p>
            <img :src="currentAvatar" alt="Current Avatar" />
          </div>
        </div>

        <!-- Buttons -->
        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Xác nhận</button>
        </div>
      </form>
    </div>

    <!-- CONFIRM SCREEN -->
    <div v-if="currentStep === 'confirm'" class="confirm-container">
      <div class="header-row">
        <HomeButton />
        <h2 class="page-title">Xác nhận chỉnh sửa</h2>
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
            {{ formData.description }}
          </div>
        </div>

        <!-- Avatar -->
        <div class="confirm-group">
          <label class="confirm-label">Avatar</label>
          <div class="confirm-avatar">
            <div class="avatar-box">
              <img :src="newAvatar || currentAvatar" alt="Book Avatar" />
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="confirm-actions">
          <button @click="backToInput" class="action-button edit-button">
            Sửa lại
          </button>
          <button
            @click="handleUpdate"
            class="action-button register-button"
            :disabled="isSubmitting"
          >
            {{ isSubmitting ? "Đang xử lý..." : "Đăng ký" }}
          </button>
        </div>
      </div>
    </div>

    <!-- COMPLETE SCREEN -->
    <div v-if="currentStep === 'complete'" class="complete-container">
      <div class="success-icon">✓</div>
      <h2 class="success-message">Bạn đã sửa thành công sách.</h2>
      <button @click="goToHome" class="btn btn-primary">
        Trở về trang chủ
      </button>
    </div>
  </div>
</template>

<script>
import bookService from "../../api/bookService";
import HomeButton from "../../components/HomeButton.vue";

export default {
  name: "BookEdit",
  components: { HomeButton },
  data() {
    return {
      currentStep: "input",
      bookId: null,
      formData: {
        name: "",
        category: "",
        author: "",
        quantity: "",
        description: "",
        avatar: null,
      },
      currentAvatar: "",
      newAvatar: null,
      errors: {},
      isSubmitting: false,
      // Categories và mapping
      categoryMapping: {
        "Khoa học": "KHTN",
        "Tiểu thuyết": "VH",
        Manga: "MANGA",
        "Sách giáo khóa": "SGK",
      },
      categoryReverseMapping: {
        KHTN: "Khoa học",
        VH: "Tiểu thuyết",
        MANGA: "Manga",
        SGK: "Sách giáo khóa",
      },
    };
  },
  mounted() {
    this.bookId = this.$route.params.id;
    if (this.bookId) {
      this.loadBookData();
    } else {
      this.$router.push("/books/search");
    }
  },
  methods: {
    // Mập tên hiển thị sang code
    getCodeFromName(displayName) {
      return this.categoryMapping[displayName] || displayName;
    },

    // Mập code sang tên hiển thị
    getCategoryName(code) {
      return this.categoryReverseMapping[code] || code;
    },

    async loadBookData() {
      try {
        const response = await bookService.getBookDetail(this.bookId);
        if (response.status === 200 && response.data) {
          const book = response.data;
          this.formData = {
            name: book.name || "",
            category: this.getCategoryName(book.category) || "",
            author: book.author || "",
            quantity: book.quantity ? book.quantity.toString() : "",
            description: book.description || "",
            avatar: null,
          };
          this.currentAvatar = book.avatar ? `/web/avatar/${book.avatar}` : "";
        }
      } catch (error) {
        console.error("Lỗi khi tải dữ liệu sách:", error);
        alert("Không thể tải thông tin sách. Vui lòng thử lại.");
        this.$router.push("/books/search");
      }
    },

    handleFileChange(event) {
      const file = event.target.files[0];
      if (file) {
        this.formData.avatar = file;
        const reader = new FileReader();
        reader.onload = (e) => {
          this.newAvatar = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    },

    validateForm() {
      this.errors = {};

      if (!this.formData.name || this.formData.name.trim() === "") {
        this.errors.name = "Hãy nhập tên sách.";
      } else if (this.formData.name.length > 100) {
        this.errors.name = "Không nhập quá 100 ký tự";
      }

      if (!this.formData.category) {
        this.errors.category = "Hãy chọn thể loại";
      }

      if (!this.formData.author || this.formData.author.trim() === "") {
        this.errors.author = "Hãy nhập tên tác giả";
      } else if (this.formData.author.length > 250) {
        this.errors.author = "Không nhập quá 250 ký tự";
      }

      if (
        !this.formData.quantity ||
        this.formData.quantity.toString().trim() === ""
      ) {
        this.errors.quantity = "Hãy nhập số lượng";
      } else if (!/^\d{1,2}$/.test(this.formData.quantity.toString())) {
        this.errors.quantity = "Hãy nhập số lượng ít hơn hoặc bằng 2 chữ số";
      }

      if (
        !this.formData.description ||
        this.formData.description.trim() === ""
      ) {
        this.errors.description = "Hãy nhập mô tả chi tiết";
      } else if (this.formData.description.length > 1000) {
        this.errors.description = "Không nhập quá 1000 ký tự";
      }

      if (!this.currentAvatar && !this.formData.avatar) {
        this.errors.avatar = "Hãy chọn avatar";
      }

      return Object.keys(this.errors).length === 0;
    },

    handleSubmit() {
      if (this.validateForm()) {
        this.currentStep = "confirm";
      }
    },

    backToInput() {
      this.currentStep = "input";
    },

    async handleUpdate() {
      this.isSubmitting = true;
      try {
        const formDataToSend = new FormData();
        formDataToSend.append("id", this.bookId);
        formDataToSend.append("name", this.formData.name);
        formDataToSend.append(
          "category",
          this.getCodeFromName(this.formData.category)
        );
        formDataToSend.append("author", this.formData.author);
        formDataToSend.append("quantity", this.formData.quantity);
        formDataToSend.append("description", this.formData.description);

        if (this.formData.avatar) {
          formDataToSend.append("avatar", this.formData.avatar);
        }

        const response = await bookService.updateBook(formDataToSend);

        if (response.status === 200) {
          this.currentStep = "complete";
        } else {
          alert(response.message || "Có lỗi xảy ra khi cập nhật sách.");
        }
      } catch (error) {
        console.error("Lỗi khi cập nhật sách:", error);
        alert("Có lỗi xảy ra. Vui lòng thử lại.");
      } finally {
        this.isSubmitting = false;
      }
    },

    goToHome() {
      this.$router.push("/");
    },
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
.book-edit-container {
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
.confirm-info,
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

/* AVATAR PREVIEW */
.avatar-preview {
  margin-top: 10px;
  position: relative;
}

.avatar-preview img {
  width: 120px;
  height: 120px;
  object-fit: cover;
  border: 2px solid #d0d0d0;
  border-radius: 4px;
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

.btn-secondary {
  background: #757575;
  color: white;
  margin-right: 15px;
}

.btn-secondary:hover {
  background: #616161;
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

/* RESPONSIVE */
@media (max-width: 768px) {
  .form-group,
  .confirm-info .info-row {
    grid-template-columns: 1fr;
    gap: 10px;
  }

  .form-group label,
  .info-label {
    padding-top: 0;
  }

  .form-actions {
    text-align: center;
  }
}
</style>
