<template>
  <div class="book-edit-container">
    <!-- INPUT SCREEN -->
    <div v-if="currentStep === 'input'" class="form-container">
      <h2 class="page-title">Sửa Sách</h2>
      
      <form @submit.prevent="handleSubmit" class="book-form">
        <!-- Tên sách -->
        <div class="form-group">
          <label for="name" class="required">Tên sách</label>
          <input
            type="text"
            id="name"
            v-model="formData.name"
            class="form-control"
            :class="{ 'is-invalid': errors.name }"
            maxlength="100"
          />
          <span v-if="errors.name" class="error-message">{{ errors.name }}</span>
        </div>

        <!-- Thể loại -->
        <div class="form-group">
          <label for="category" class="required">Thể loại</label>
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
          <span v-if="errors.category" class="error-message">{{ errors.category }}</span>
        </div>

        <!-- Tác giả -->
        <div class="form-group">
          <label for="author" class="required">Tác giả</label>
          <input
            type="text"
            id="author"
            v-model="formData.author"
            class="form-control"
            :class="{ 'is-invalid': errors.author }"
            maxlength="250"
            
          />
          <span v-if="errors.author" class="error-message">{{ errors.author }}</span>
        </div>

        <!-- Số lượng -->
        <div class="form-group">
          <label for="quantity" class="required">Số lượng</label>
          <input
            type="number"
            id="quantity"
            v-model="formData.quantity"
            class="form-control"
            :class="{ 'is-invalid': errors.quantity }"
            maxlength="2"
          />
          <span v-if="errors.quantity" class="error-message">{{ errors.quantity }}</span>
        </div>

        <!-- Mô tả chi tiết -->
        <div class="form-group">
          <label for="description" class="required">Mô tả chi tiết</label>
          <textarea
            id="description"
            v-model="formData.description"
            class="form-control"
            :class="{ 'is-invalid': errors.description }"
            rows="5"
            maxlength="1000"
          ></textarea>
          <span v-if="errors.description" class="error-message">{{ errors.description }}</span>
        </div>

        <!-- Avatar -->
        <div class="form-group">
          <label for="avatar" class="required">Avatar</label>
          <input
            type="file"
            id="avatar"
            @change="handleFileChange"
            class="form-control"
            :class="{ 'is-invalid': errors.avatar }"
            accept="image/*"
          />
          <span v-if="errors.avatar" class="error-message">{{ errors.avatar }}</span>
          
          <!-- Preview current avatar -->
          <div v-if="currentAvatar && !newAvatar" class="avatar-preview">
            <p>Avatar hiện tại:</p>
            <img :src="currentAvatar" alt="Current Avatar" />
          </div>
          
          <!-- Preview new avatar -->
          <div v-if="newAvatar" class="avatar-preview">
            <p>Avatar mới:</p>
            <img :src="newAvatar" alt="New Avatar" />
          </div>
        </div>

        <!-- Buttons -->
        <div class="form-actions">
          <button type="button" @click="goBack" class="btn btn-secondary">
            Quay lại
          </button>
          <button type="submit" class="btn btn-primary">
            Xác nhận
          </button>
        </div>
      </form>
    </div>

    <!-- CONFIRM SCREEN -->
    <div v-if="currentStep === 'confirm'" class="confirm-container">
      <h2 class="page-title">Xác nhận thông tin</h2>
      
      <div class="confirm-info">
        <div class="info-row">
          <span class="info-label">Tên sách:</span>
          <span class="info-value">{{ formData.name }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Thể loại:</span>
          <span class="info-value">{{ formData.category }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Tác giả:</span>
          <span class="info-value">{{ formData.author }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Số lượng:</span>
          <span class="info-value">{{ formData.quantity }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Mô tả chi tiết:</span>
          <span class="info-value">{{ formData.description }}</span>
        </div>
        
        <div class="info-row">
          <span class="info-label">Avatar:</span>
          <div class="avatar-display">
            <img 
              :src="newAvatar || currentAvatar" 
              alt="Book Avatar" 
            />
          </div>
        </div>
      </div>

      <div class="form-actions">
        <button @click="backToInput" class="btn btn-secondary">
          Sửa lại
        </button>
        <button @click="handleUpdate" class="btn btn-primary" :disabled="isSubmitting">
          {{ isSubmitting ? 'Đang xử lý...' : 'Xác nhận' }}
        </button>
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
import bookService  from '../../api/bookService';

export default {
  name: 'BookEdit',
  data() {
    return {
      currentStep: 'input',
      bookId: null,
      formData: {
        name: '',
        category: '',
        author: '',
        quantity: '',
        description: '',
        avatar: null
      },
      currentAvatar: '',
      newAvatar: null,
      errors: {},
      isSubmitting: false
    };
  },
  mounted() {
    this.bookId = this.$route.params.id;
    if (this.bookId) {
      this.loadBookData();
    } else {
      this.$router.push('/books/search');
    }
  },
  methods: {
    async loadBookData() {
      try {
        const response = await bookService.getBookDetail(this.bookId);
        console.log('DETAIL RESPONSE:', response);
        if (response.status === 200 && response.data) {
          const book = response.data;
          this.formData = {
            name: book.name || '',
            category: book.category || '',
            author: book.author || '',
            quantity: book.quantity ? book.quantity.toString() : '',
            description: book.description || '',
            avatar: null
          };
          this.currentAvatar = book.avatar ? `/web/avatar/${book.avatar}` : '';
        }
      } catch (error) {
        console.error('Lỗi khi tải dữ liệu sách:', error);
        alert('Không thể tải thông tin sách. Vui lòng thử lại.');
        this.$router.push('/books/search');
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
      
      if (!this.formData.name || this.formData.name.trim() === '') {
        this.errors.name = 'Hãy nhập tên sách.';
      } else if (this.formData.name.length > 100) {
        this.errors.name = 'Không nhập quá 100 ký tự';
      }
      
      if (!this.formData.category) {
        this.errors.category = 'Hãy chọn thể loại';
      }
      
      if (!this.formData.author || this.formData.author.trim() === '') {
        this.errors.author = 'Hãy nhập tên tác giả';
      } else if (this.formData.author.length > 250) {
        this.errors.author = 'Không nhập quá 250 ký tự';
      }
      
      if (this.formData.quantity === null ||this.formData.quantity === '' ||isNaN(this.formData.quantity) ||this.formData.quantity < 0) {
        this.errors.quantity = 'Hãy nhập số lượng';
      } else if (!/^\d{1,2}$/.test(this.formData.quantity)) {
        this.errors.quantity = 'Hãy nhập số lượng ít hơn hoặc bằng 2 chữ số';
      }
      
      if (!this.formData.description || this.formData.description.trim() === '') {
        this.errors.description = 'Hãy nhập mô tả chi tiết';
      } else if (this.formData.description.length > 1000) {
        this.errors.description = 'Không nhập quá 1000 ký tự';
      }
      
      if (!this.currentAvatar && !this.formData.avatar) {
        this.errors.avatar = 'Hãy chọn avatar';
      }
      
      return Object.keys(this.errors).length === 0;
    },
    
    handleSubmit() {
      if (this.validateForm()) {
        this.currentStep = 'confirm';
      }
    },
    
    backToInput() {
      this.currentStep = 'input';
    },
    
    async handleUpdate() {
      this.isSubmitting = true;
      try {
        const formDataToSend = new FormData();
        formDataToSend.append('id', this.bookId);
        formDataToSend.append('name', this.formData.name);
        formDataToSend.append('category', this.formData.category);
        formDataToSend.append('author', this.formData.author);
        formDataToSend.append('quantity', this.formData.quantity);
        formDataToSend.append('description', this.formData.description);
        
        if (this.formData.avatar) {
          formDataToSend.append('avatar', this.formData.avatar);
        }
        
        const response = await bookService.updateBook(formDataToSend);

        
        if (response.status === 200) {
          this.currentStep = 'complete';
        } else {
          alert(response.message || 'Có lỗi xảy ra khi cập nhật sách.');
        }
      } catch (error) {
        console.error('Lỗi khi cập nhật sách:', error);
        alert('Có lỗi xảy ra. Vui lòng thử lại.');
      } finally {
        this.isSubmitting = false;
      }
    },
    
    goToHome() {
      this.$router.push('/');
    },
    
    goBack() {
      this.$router.push('/books/search');
    }
  }
};


</script>

<style scoped>
.book-edit-container {
  max-width: 800px;
  margin: 0 auto;
  padding: 20px;
}

.page-title {
  font-size: 24px;
  font-weight: bold;
  margin-bottom: 30px;
  text-align: center;
  color: #333;
}

.book-form {
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.form-group {
  display: grid;
  grid-template-columns: 120px 1fr;
  align-items: center;
  gap: 12px;
  margin-top: 12px ;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #333;
}

.form-group label.required::after {
  content: " *";
  color: red;
}

.form-control {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
  transition: border-color 0.3s;
}

.form-control:focus {
  outline: none;
  border-color: #007bff;
}

.form-control.is-invalid {
  border-color: #dc3545;
}

.error-message {
  display: block;
  color: #dc3545;
  font-size: 13px;
  margin-top: 5px;
}

.avatar-preview {
  margin-top: 15px;
}

.avatar-preview p {
  margin-bottom: 8px;
  font-weight: 600;
  color: #555;
}

.avatar-preview img {
  max-width: 200px;
  max-height: 200px;
  border: 2px solid #ddd;
  border-radius: 8px;
  object-fit: cover;
}

.form-actions {
  display: flex;
  justify-content: space-between;
  margin-top: 30px;
  gap: 15px;
}

.btn {
  padding: 12px 30px;
  border: none;
  border-radius: 4px;
  font-size: 16px;
  cursor: pointer;
  transition: all 0.3s;
  font-weight: 600;
}

.btn-primary {
  background-color: #007bff;
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background-color: #0056b3;
}

.btn-primary:disabled {
  background-color: #6c757d;
  cursor: not-allowed;
}

.btn-secondary {
  background-color: #6c757d;
  color: white;
}

.btn-secondary:hover {
  background-color: #545b62;
}

.confirm-container {
  background: #fff;
  padding: 30px;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.confirm-info {
  margin-bottom: 30px;
}

.info-row {
  display: flex;
  padding: 15px 0;
  border-bottom: 1px solid #eee;
}

.info-row:last-child {
  border-bottom: none;
}

.info-label {
  font-weight: 600;
  color: #555;
  width: 150px;
  flex-shrink: 0;
}

.info-value {
  color: #333;
  flex: 1;
  word-break: break-word;
}

.avatar-display img {
  max-width: 200px;
  max-height: 200px;
  border: 2px solid #ddd;
  border-radius: 8px;
  object-fit: cover;
}

.complete-container {
  text-align: center;
  background: #fff;
  padding: 50px 30px;
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.success-icon {
  width: 80px;
  height: 80px;
  background-color: #28a745;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 50px;
  margin: 0 auto 30px;
}

.success-message {
  font-size: 22px;
  color: #333;
  margin-bottom: 30px;
}

@media (max-width: 768px) {
  .book-edit-container {
    padding: 10px;
  }

  .form-actions {
    flex-direction: column;
  }

  .btn {
    width: 100%;
  }

  .info-row {
    flex-direction: column;
  }

  .info-label {
    width: 100%;
    margin-bottom: 5px;
  }
}
</style>