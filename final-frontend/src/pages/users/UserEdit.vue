<template>
  <div class="user-edit-container">
    <div class="form-wrapper">
      <div class="header-row">
        <HomeButton />
        <h2 class="form-title">
          {{
            currentStep === "input" ? "Sửa người dùng" : "Xác nhận chỉnh sửa"
          }}
        </h2>
      </div>

      <!-- Loading State -->
      <div v-if="isLoading" class="loading-message">Đang tải dữ liệu...</div>

      <!-- STEP 1: INPUT FORM -->
      <form
        v-else-if="!isLoading && userData && currentStep === 'input'"
        @submit.prevent="goToConfirm"
        class="user-form"
      >
        <!-- Họ và Tên -->
        <div class="form-group">
          <label for="name" class="form-label">Họ và Tên</label>
          <input
            type="text"
            id="name"
            v-model="formData.name"
            class="form-input"
            :class="{ error: errors.name }"
            maxlength="100"
          />
          <span v-if="errors.name" class="error-message">{{
            errors.name
          }}</span>
        </div>

        <!-- Phân loại -->
        <div class="form-group">
          <label class="form-label">Phân loại</label>
          <div class="radio-group">
            <label class="radio-label">
              <input
                type="radio"
                v-model="formData.type"
                value="2"
                name="type"
              />
              <span>Giáo viên</span>
            </label>
            <label class="radio-label">
              <input
                type="radio"
                v-model="formData.type"
                value="1"
                name="type"
              />
              <span>Sinh viên</span>
            </label>
          </div>
          <span v-if="errors.type" class="error-message">{{
            errors.type
          }}</span>
        </div>

        <!-- ID -->
        <div class="form-group">
          <label for="user_code" class="form-label">ID</label>
          <input
            type="text"
            id="user_code"
            v-model="formData.user_code"
            class="form-input"
            :class="{ error: errors.user_code }"
            maxlength="10"
            @input="validateUserCode"
          />
          <span v-if="errors.user_code" class="error-message">{{
            errors.user_code
          }}</span>
        </div>

        <!-- Avatar -->
        <div class="form-group">
          <label for="avatar" class="form-label">Avatar</label>
          <div class="avatar-input-container">
            <div class="avatar-box">
              <img v-if="avatarPreview" :src="avatarPreview" alt="Avatar" />
              <span v-else>IMAGE</span>
            </div>
            <div class="file-input-group">
              <input
                type="text"
                :value="avatarFileName"
                class="form-input file-display"
                :class="{ error: errors.avatar }"
                readonly
                placeholder="Giữ ảnh hiện tại hoặc chọn ảnh mới..."
              />
              <label for="avatar-file" class="browse-button">Browse</label>
              <input
                type="file"
                id="avatar-file"
                ref="avatarInput"
                @change="handleFileChange"
                accept="image/jpeg,image/jpg,image/png,image/gif"
                style="display: none"
              />
            </div>
          </div>
          <span v-if="errors.avatar" class="error-message">{{
            errors.avatar
          }}</span>
        </div>

        <!-- Mô tả thêm -->
        <div class="form-group">
          <label for="description" class="form-label">Mô tả thêm</label>
          <textarea
            id="description"
            v-model="formData.description"
            class="form-textarea"
            :class="{ error: errors.description }"
            maxlength="1000"
            rows="6"
          ></textarea>
          <span v-if="errors.description" class="error-message">{{
            errors.description
          }}</span>
        </div>

        <!-- Submit Button -->
        <div class="form-actions">
          <button type="submit" class="submit-button">Xác Nhận</button>
        </div>
      </form>

      <!-- STEP 2: CONFIRM DISPLAY -->
      <div v-if="currentStep === 'confirm'" class="confirm-view">
        <!-- Họ và Tên -->
        <div class="confirm-group">
          <label class="confirm-label">Họ và Tên</label>
          <div class="confirm-value">{{ formData.name }}</div>
        </div>

        <!-- Phân loại -->
        <div class="confirm-group">
          <label class="confirm-label">Phân loại</label>
          <div class="confirm-value">
            {{ formData.type === "1" ? "Sinh viên" : "Giáo viên" }}
          </div>
        </div>

        <!-- ID -->
        <div class="confirm-group">
          <label class="confirm-label">ID</label>
          <div class="confirm-value">{{ formData.user_code }}</div>
        </div>

        <!-- Avatar -->
        <div class="confirm-group">
          <label class="confirm-label">Avatar</label>
          <div class="confirm-avatar">
            <div class="avatar-box">
              <img v-if="avatarPreview" :src="avatarPreview" alt="Avatar" />
              <span v-else>IMAGE</span>
            </div>
          </div>
        </div>

        <!-- Mô tả thêm -->
        <div class="confirm-group">
          <label class="confirm-label">Mô tả thêm</label>
          <div class="confirm-value confirm-description">
            {{ formData.description }}
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="confirm-actions">
          <button @click="goBackToEdit" class="action-button edit-button">
            Sửa lại
          </button>
          <button
            @click="handleFinalSubmit"
            class="action-button register-button"
            :disabled="isSubmitting"
          >
            {{ isSubmitting ? "Đang xử lý..." : "Đăng ký" }}
          </button>
        </div>
      </div>

      <!-- Error State -->
      <div v-if="loadError" class="error-state">
        <p>{{ loadError }}</p>
        <button @click="$router.push('/users')" class="back-button">
          Quay lại danh sách
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import userService from "../../api/userService";
import HomeButton from "../../components/HomeButton.vue";

export default {
  name: "UserEdit",
  components: { HomeButton },

  data() {
    return {
      currentStep: "input", // 'input' or 'confirm'
      userId: null,
      userData: null,
      formData: {
        type: "",
        name: "",
        user_code: "",
        description: "",
        existing_avatar: "",
      },
      originalUserCode: "", // Lưu ID gốc để so sánh
      avatarFile: null,
      avatarFileName: "",
      avatarPreview: null,
      errors: {},
      isLoading: true,
      isSubmitting: false,
      loadError: "",
      successMessage: "",
    };
  },

  async mounted() {
    // Get user ID from route params
    this.userId = this.$route.params.id;

    if (!this.userId) {
      this.loadError = "Missing user ID";
      this.isLoading = false;
      return;
    }

    // Load user data
    await this.loadUserData();
  },

  methods: {
    /**
     * Validate user_code format (only English letters and numbers)
     */
    validateUserCode() {
      const value = this.formData.user_code;
      // Remove non-English characters
      this.formData.user_code = value.replace(/[^a-zA-Z0-9]/g, "");
    },

    /**
     * Load user data from API
     */
    async loadUserData() {
      try {
        this.isLoading = true;
        const response = await userService.getUserById(this.userId);

        if (response.status === 200 && response.data) {
          this.userData = response.data;

          // Pre-fill form with user data
          this.formData = {
            type: String(response.data.type),
            name: response.data.name,
            user_code: response.data.identity_code,
            description: response.data.description,
            existing_avatar: response.data.avatar,
          };

          // Lưu ID gốc
          this.originalUserCode = response.data.identity_code;

          // Set avatar preview - ensure we have the avatar URL
          if (response.data.avatar && response.data.avatar.trim()) {
            this.avatarPreview = `http://localhost:8000/web/image/avatar/${response.data.avatar}`;
            console.log("Avatar preview set:", this.avatarPreview); // Debug log
          } else {
            this.avatarPreview = null;
            console.log("No avatar found for user"); // Debug log
          }
        } else {
          this.loadError = "Không thể tải thông tin người dùng";
        }
      } catch (error) {
        this.loadError = error.message || "Lỗi khi tải dữ liệu";
      } finally {
        this.isLoading = false;
      }
    },

    /**
     * Handle file selection
     */
    handleFileChange(event) {
      const file = event.target.files[0];

      if (!file) {
        this.avatarFile = null;
        this.avatarFileName = "";
        // Reset to original avatar if exists
        if (
          this.formData.existing_avatar &&
          this.formData.existing_avatar.trim()
        ) {
          this.avatarPreview = `http://localhost:8000/web/image/avatar/${this.formData.existing_avatar}`;
        } else {
          this.avatarPreview = null;
        }
        return;
      }

      // Validate file type
      const allowedTypes = [
        "image/jpeg",
        "image/jpg",
        "image/png",
        "image/gif",
      ];
      if (!allowedTypes.includes(file.type)) {
        this.errors.avatar = "Chỉ chấp nhận file ảnh (JPG, PNG, GIF)";
        this.avatarFile = null;
        this.avatarFileName = "";
        // Reset to original avatar
        if (
          this.formData.existing_avatar &&
          this.formData.existing_avatar.trim()
        ) {
          this.avatarPreview = `http://localhost:8000/web/image/avatar/${this.formData.existing_avatar}`;
        } else {
          this.avatarPreview = null;
        }
        return;
      }

      // Validate file size (max 2MB)
      const maxSize = 2 * 1024 * 1024; // 2MB
      if (file.size > maxSize) {
        this.errors.avatar = "File quá lớn. Kích thước tối đa là 2MB";
        this.avatarFile = null;
        this.avatarFileName = "";
        // Reset to original avatar
        if (
          this.formData.existing_avatar &&
          this.formData.existing_avatar.trim()
        ) {
          this.avatarPreview = `http://localhost:8000/web/image/avatar/${this.formData.existing_avatar}`;
        } else {
          this.avatarPreview = null;
        }
        return;
      }

      // File is valid
      this.avatarFile = file;
      this.avatarFileName = file.name;
      this.errors.avatar = "";

      // Generate new preview
      const reader = new FileReader();
      reader.onload = (e) => {
        this.avatarPreview = e.target.result;
      };
      reader.readAsDataURL(file);
    },

    /**
     * Validate entire form
     */
    validateForm() {
      this.errors = {};
      let isValid = true;

      // Validate name
      if (!this.formData.name.trim()) {
        this.errors.name = "Hãy nhập họ và tên. Không nhập quá 100 ký tự";
        isValid = false;
      } else if (this.formData.name.length > 100) {
        this.errors.name = "Không nhập quá 100 ký tự";
        isValid = false;
      }

      // Validate type
      if (!this.formData.type) {
        this.errors.type = "Hãy chọn phân loại";
        isValid = false;
      }

      // Validate ID
      if (!this.formData.user_code.trim()) {
        this.errors.user_code =
          "Hãy nhập ID. Chỉ nhập không quá 10 ký tự chữ hoặc số tiếng Anh.";
        isValid = false;
      } else if (this.formData.user_code.length > 10) {
        this.errors.user_code = "ID không được quá 10 ký tự";
        isValid = false;
      } else if (!/^[a-zA-Z0-9]+$/.test(this.formData.user_code)) {
        this.errors.user_code = "ID chỉ được chứa chữ cái và số tiếng Anh";
        isValid = false;
      }

      // Validate description
      if (!this.formData.description.trim()) {
        this.errors.description =
          "Hãy nhập mô tả chi tiết. Không nhập quá 1000 ký tự";
        isValid = false;
      } else if (this.formData.description.length > 1000) {
        this.errors.description = "Không nhập quá 1000 ký tự";
        isValid = false;
      }

      // Avatar validation - for edit, avatar is not required (can keep existing)
      // Only validate if user chose a new file but it failed validation
      if (this.avatarFile === null && !this.formData.existing_avatar) {
        this.errors.avatar = "Hãy chọn avatar";
        isValid = false;
      }

      return isValid;
    },

    /**
     * Go to confirmation step
     */
    async goToConfirm() {
      // Clear previous messages
      this.successMessage = "";

      // Validate form
      if (!this.validateForm()) {
        return;
      }

      // Check if ID changed and if new ID already exists
      if (this.formData.user_code !== this.originalUserCode) {
        try {
          const response = await userService.checkIdentityCode(
            this.formData.user_code
          );

          if (response.status === 200 && response.data.exists) {
            // ID already exists, show error
            this.errors.user_code = "ID người dùng đã tồn tại";
            return;
          }
        } catch (error) {
          console.error("Error checking ID:", error);
          alert("Không thể kiểm tra ID. Vui lòng thử lại.");
          return;
        }
      }

      // Move to confirm step
      this.currentStep = "confirm";

      // Scroll to top
      window.scrollTo({ top: 0, behavior: "smooth" });
    },

    /**
     * Go back to edit form
     */
    goBackToEdit() {
      this.currentStep = "input";
      window.scrollTo({ top: 0, behavior: "smooth" });
    },

    /**
     * Handle final submission (from confirm screen)
     */
    async handleFinalSubmit() {
      this.isSubmitting = true;

      try {
        // Call API to update user
        const response = await userService.updateUser(
          this.userId,
          this.formData,
          this.avatarFile
        );

        // Redirect to complete screen immediately
        const userType = this.formData.type === "2" ? "giáo viên" : "học sinh";

        this.$router.push({
          path: "/complete",
          query: { message: `Bạn đã sửa thành công ${userType}.` },
        });
      } catch (error) {
        // Show error message
        const errorMessage =
          error.message || "Có lỗi xảy ra khi cập nhật người dùng";

        // Check if it's a validation error from server
        if (errorMessage.includes("tồn tại")) {
          // Go back to input form to show error
          this.currentStep = "input";
          this.errors.user_code = errorMessage;
        } else {
          alert(errorMessage);
        }
      } finally {
        this.isSubmitting = false;
      }
    },
  },
};
</script>

<style scoped>
/* CONTAINER */
.user-edit-container {
  min-height: 100vh;
  background: #ffffff;
  padding: 40px 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

/* FORM WRAPPER */
.form-wrapper {
  width: 100%;
  max-width: 800px;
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

.form-title {
  flex: 1;
  font-size: 24px;
  font-weight: 600;
  color: #333;
  text-align: center;
  margin: 0;
}

.loading-message {
  text-align: center;
  padding: 40px;
  color: #666;
  font-size: 16px;
}

.error-state {
  text-align: center;
  padding: 40px;
}

.error-state p {
  color: #dc3545;
  margin-bottom: 20px;
}

.back-button {
  padding: 10px 30px;
  background-color: #6c757d;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
}

.back-button:hover {
  background-color: #5a6268;
}

/* INPUT FORM STYLES */
.user-form {
  padding: 30px;
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 15px 20px;
  align-items: start;
}

.form-group {
  display: contents;
}

.form-label {
  font-weight: 500;
  color: #333;
  padding-top: 10px;
  text-align: left;
}

.form-input {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #ccc;
  background-color: #e8f4f8;
  border-radius: 3px;
  font-size: 14px;
}

.form-input.readonly {
  background-color: #f0f0f0;
  cursor: not-allowed;
  color: #666;
}

.form-input:focus:not(.readonly) {
  outline: none;
  border-color: #4a90a4;
}

.form-input.error {
  border-color: #dc3545;
  background-color: #ffe6e6;
}

.form-textarea {
  width: 100%;
  padding: 8px 12px;
  border: 1px solid #ccc;
  background-color: #e8f4f8;
  border-radius: 3px;
  font-size: 14px;
  resize: vertical;
  font-family: inherit;
}

.form-textarea:focus {
  outline: none;
  border-color: #4a90a4;
}

.form-textarea.error {
  border-color: #dc3545;
  background-color: #ffe6e6;
}

.radio-group {
  display: flex;
  gap: 30px;
  align-items: center;
  padding-top: 8px;
}

.radio-label {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  font-size: 14px;
}

.radio-label input[type="radio"] {
  cursor: pointer;
  margin: 0;
}

.avatar-section {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.existing-avatar {
  display: flex;
  justify-content: flex-start;
}

.avatar-input-container {
  display: flex;
  flex-direction: column;
  gap: 10px;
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

.file-input-group {
  display: flex;
  gap: 10px;
  align-items: center;
}

.file-display {
  flex: 1;
  cursor: default;
}

.browse-button {
  padding: 8px 20px;
  background-color: #3b6fb4;
  color: white;
  border: none;
  border-radius: 3px;
  cursor: pointer;
  font-size: 14px;
  white-space: nowrap;
}

.browse-button:hover {
  background-color: #2d5a92;
}

.error-message {
  grid-column: 2;
  color: #dc3545;
  font-size: 13px;
  margin-top: 5px;
}

.form-actions {
  grid-column: 1 / -1;
  display: flex;
  justify-content: center;
  margin-top: 30px;
}

.submit-button {
  padding: 12px 50px;
  background-color: #3b6fb4;
  color: white;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  transition: background-color 0.3s;
}

.submit-button:hover:not(:disabled) {
  background-color: #2d5a92;
}

.submit-button:disabled {
  background-color: #999;
  cursor: not-allowed;
}

/* CONFIRM VIEW STYLES */
.confirm-view {
  padding: 30px;
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 15px 20px;
  align-items: start;
}

.confirm-note {
  font-size: 13px;
  color: #666;
  font-style: italic;
  margin-bottom: 10px;
}

.confirm-group {
  display: grid;
  grid-template-columns: 150px 1fr;
  gap: 15px;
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

.confirm-actions {
  grid-column: 1 / -1;
  display: flex;
  justify-content: center;
  gap: 20px;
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

.db-note {
  font-size: 12px;
  color: #666;
  margin-top: 20px;
  padding: 10px;
  background-color: #f8f9fa;
  border-left: 3px solid #4a90a4;
}

.db-note-detail {
  font-size: 11px;
  color: #666;
  margin-top: 10px;
  padding: 10px;
  background-color: #f8f9fa;
  border: 1px solid #ddd;
  white-space: pre-line;
  line-height: 1.6;
}

.success-message {
  margin-top: 20px;
  padding: 15px;
  background-color: #d4edda;
  color: #155724;
  border: 1px solid #c3e6cb;
  border-radius: 4px;
  text-align: center;
  font-weight: 500;
}
</style>
