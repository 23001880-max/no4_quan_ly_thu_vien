<template>
  <div class="category-manager">
    <h2 class="page-title">Quản lý Thể loại</h2>
    
    <!-- Add New Category Section -->
    <div class="add-category-section">
      <h3>Thêm Thể loại Mới</h3>
      <div class="add-form">
        <div class="form-group">
          <label for="categoryCode">Mã thể loại *</label>
          <input
            id="categoryCode"
            v-model="newCategory.code"
            type="text"
            class="form-control"
            :class="{ 'is-invalid': errors.code }"
            placeholder="VD: KHTN, VH, etc."
            maxlength="10"
          />
          <span v-if="errors.code" class="error-message">{{ errors.code }}</span>
        </div>
        
        <div class="form-group">
          <label for="categoryName">Tên thể loại *</label>
          <input
            id="categoryName"
            v-model="newCategory.name"
            type="text"
            class="form-control"
            :class="{ 'is-invalid': errors.name }"
            placeholder="VD: Khoa học, Tiểu thuyết, etc."
            maxlength="100"
          />
          <span v-if="errors.name" class="error-message">{{ errors.name }}</span>
        </div>
        
        <div class="form-actions">
          <button 
            @click="handleAddCategory" 
            class="btn btn-primary"
            :disabled="isAdding"
          >
            {{ isAdding ? 'Đang thêm...' : 'Thêm thể loại' }}
          </button>
          <button @click="goBackToSearch" class="btn btn-secondary">
            Quay lại
          </button>
        </div>
      </div>
    </div>
    
    <!-- Existing Categories Section -->
    <div class="categories-section">
      <h3>Danh sách Thể loại Hiện có</h3>
      <div v-if="isLoading" class="loading">Đang tải...</div>
      
      <div v-else-if="categories.length === 0" class="empty-state">
        Chưa có thể loại nào
      </div>
      
      <div v-else class="category-list">
        <div 
          v-for="category in categories" 
          :key="category.code" 
          class="category-item"
        >
          <div class="category-info">
            <div class="category-code">{{ category.code }}</div>
            <div class="category-name">{{ category.name }}</div>
            <div class="category-status" :class="{ active: category.active }">
              {{ category.active ? 'Hoạt động' : 'Không hoạt động' }}
            </div>
          </div>
          
          <div class="category-actions">
            <button 
              @click="handleCheckUsage(category)" 
              class="btn btn-info btn-sm"
              :disabled="isChecking === category.code"
            >
              {{ isChecking === category.code ? 'Đang kiểm tra...' : 'Kiểm tra sử dụng' }}
            </button>
            <button 
              @click="handleRemoveCategory(category)" 
              class="btn btn-danger btn-sm"
              :disabled="isRemoving === category.code"
            >
              {{ isRemoving === category.code ? 'Đang xóa...' : 'Xóa' }}
            </button>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Usage Check Modal -->
    <div v-if="showUsageModal" class="modal-overlay" @click="closeUsageModal">
      <div class="modal-content" @click.stop>
        <h3>Kiểm tra sử dụng Thể loại</h3>
        <div v-if="usageInfo" class="usage-info">
          <p><strong>Mã thể loại:</strong> {{ usageInfo.code }}</p>
          <p><strong>Số sách đang sử dụng:</strong> {{ usageInfo.book_count }}</p>
          <p :class="{ 'can-delete': usageInfo.can_delete, 'cannot-delete': !usageInfo.can_delete }">
            <strong>Trạng thái:</strong> 
            {{ usageInfo.can_delete ? 'Có thể xóa' : 'Không thể xóa' }}
          </p>
          <p v-if="!usageInfo.can_delete" class="warning">
            ⚠️ Cần chuyển hoặc xóa tất cả sách trong thể loại này trước khi xóa.
          </p>
        </div>
        <div class="modal-actions">
          <button @click="closeUsageModal" class="btn btn-secondary">Đóng</button>
        </div>
      </div>
    </div>
    
    <!-- Notification -->
    <div v-if="notification.show" :class="['notification', notification.type]">
      {{ notification.message }}
      <button @click="notification.show = false" class="close-btn">&times;</button>
    </div>
  </div>
</template>

<script>
import categoryService from '../../api/categoryService';

export default {
  name: 'CategoriesManager',
  data() {
    return {
      categories: [],
      isLoading: false,
      isAdding: false,
      isChecking: null,
      isRemoving: null,
      showUsageModal: false,
      usageInfo: null,
      newCategory: {
        code: '',
        name: ''
      },
      errors: {},
      notification: {
        show: false,
        message: '',
        type: 'success'
      }
    };
  },
  mounted() {
    this.loadCategories();
  },
  methods: {
    async loadCategories() {
      this.isLoading = true;
      try {
        const response = await categoryService.getCategories();
        if (response.status === 200) {
          this.categories = response.data || [];
        }
      } catch (error) {
        this.showNotification('Lỗi tải danh sách thể loại: ' + error.message, 'error');
      } finally {
        this.isLoading = false;
      }
    },

    validateNewCategory() {
      this.errors = {};
      
      if (!this.newCategory.code || this.newCategory.code.trim() === '') {
        this.errors.code = 'Mã thể loại không được để trống';
      } else if (this.newCategory.code.length > 10) {
        this.errors.code = 'Mã thể loại không quá 10 ký tự';
      }
      
      if (!this.newCategory.name || this.newCategory.name.trim() === '') {
        this.errors.name = 'Tên thể loại không được để trống';
      } else if (this.newCategory.name.length > 100) {
        this.errors.name = 'Tên thể loại không quá 100 ký tự';
      }
      
      // Check for duplicate code
      const existingCategory = this.categories.find(cat => cat.code === this.newCategory.code.trim());
      if (existingCategory) {
        this.errors.code = 'Mã thể loại đã tồn tại';
      }
      
      return Object.keys(this.errors).length === 0;
    },

    async handleAddCategory() {
      if (!this.validateNewCategory()) {
        return;
      }

      this.isAdding = true;
      try {
        const response = await categoryService.addCategory({
          code: this.newCategory.code.trim(),
          name: this.newCategory.name.trim()
        });

        if (response.status === 201) {
          this.showNotification('Thêm thể loại thành công!', 'success');
          this.categories.push(response.data);
          this.resetForm();
        } else {
          this.showNotification(response.message || 'Thêm thể loại thất bại', 'error');
        }
      } catch (error) {
        this.showNotification(error.message || 'Lỗi khi thêm thể loại', 'error');
      } finally {
        this.isAdding = false;
      }
    },

    async handleCheckUsage(category) {
      this.isChecking = category.code;
      try {
        const response = await categoryService.checkCategoryUsage(category.code);
        if (response.status === 200) {
          this.usageInfo = response.data;
          this.showUsageModal = true;
        } else {
          this.showNotification(response.message || 'Kiểm tra sử dụng thất bại', 'error');
        }
      } catch (error) {
        this.showNotification(error.message || 'Lỗi khi kiểm tra sử dụng', 'error');
      } finally {
        this.isChecking = null;
      }
    },

    async handleRemoveCategory(category) {
      if (!confirm(`Bạn có chắc chắn muốn xóa thể loại "${category.code} - ${category.name}"?`)) {
        return;
      }

      this.isRemoving = category.code;
      try {
        const response = await categoryService.removeCategory(category.code);
        if (response.status === 200) {
          this.showNotification('Xóa thể loại thành công!', 'success');
          this.categories = this.categories.filter(cat => cat.code !== category.code);
        } else {
          this.showNotification(response.message || 'Xóa thể loại thất bại', 'error');
        }
      } catch (error) {
        this.showNotification(error.message || 'Lỗi khi xóa thể loại', 'error');
      } finally {
        this.isRemoving = null;
      }
    },

    resetForm() {
      this.newCategory = {
        code: '',
        name: ''
      };
      this.errors = {};
    },

    closeUsageModal() {
      this.showUsageModal = false;
      this.usageInfo = null;
    },

    showNotification(message, type = 'success') {
      this.notification = {
        show: true,
        message,
        type
      };
      
      setTimeout(() => {
        this.notification.show = false;
      }, 5000);
    },

    goBackToSearch() {
      this.$router.push('/books');
    }
  }
};
</script>

<style scoped>
.category-manager {
  max-width: 1000px;
  margin: 0 auto;
  padding: 20px;
  background: #f8f9fa;
  min-height: 100vh;
}

.page-title {
  font-size: 28px;
  font-weight: bold;
  text-align: center;
  margin-bottom: 30px;
  color: #333;
}

.add-category-section, .categories-section {
  background: white;
  border-radius: 8px;
  padding: 25px;
  margin-bottom: 25px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.add-category-section h3, .categories-section h3 {
  font-size: 20px;
  margin-bottom: 20px;
  color: #333;
  border-bottom: 2px solid #007bff;
  padding-bottom: 10px;
}

.add-form {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 20px;
  margin-bottom: 20px;
}

.form-group {
  margin-bottom: 15px;
}

.form-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: 600;
  color: #333;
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
  font-size: 12px;
  margin-top: 5px;
}

.form-actions {
  grid-column: 1 / -1;
  display: flex;
  justify-content: flex-start;
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.3s;
  font-weight: 600;
  margin-right: 10px;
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

.btn-info {
  background-color: #17a2b8;
  color: white;
}

.btn-danger {
  background-color: #dc3545;
  color: white;
}

.btn-secondary {
  background-color: #6c757d;
  color: white;
}

.btn-sm {
  padding: 6px 12px;
  font-size: 12px;
}

.category-list {
  display: grid;
  gap: 15px;
}

.category-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 15px;
  border: 1px solid #ddd;
  border-radius: 6px;
  background: #f8f9fa;
}

.category-info {
  flex: 1;
}

.category-code {
  font-weight: bold;
  color: #007bff;
  font-size: 16px;
  margin-bottom: 5px;
}

.category-name {
  color: #333;
  font-size: 14px;
  margin-bottom: 5px;
}

.category-status {
  font-size: 12px;
  padding: 2px 8px;
  border-radius: 12px;
  background: #dc3545;
  color: white;
}

.category-status.active {
  background: #28a745;
}

.category-actions {
  display: flex;
  gap: 8px;
}

.loading, .empty-state {
  text-align: center;
  padding: 40px;
  color: #666;
  font-style: italic;
}

.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  padding: 30px;
  border-radius: 8px;
  max-width: 500px;
  width: 90%;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

.modal-content h3 {
  margin-bottom: 20px;
  color: #333;
}

.usage-info p {
  margin-bottom: 10px;
  line-height: 1.5;
}

.can-delete {
  color: #28a745;
}

.cannot-delete {
  color: #dc3545;
}

.warning {
  background: #fff3cd;
  border: 1px solid #ffeaa7;
  padding: 10px;
  border-radius: 4px;
  margin-top: 10px;
}

.modal-actions {
  margin-top: 20px;
  text-align: right;
}

.notification {
  position: fixed;
  top: 20px;
  right: 20px;
  padding: 15px 20px;
  border-radius: 4px;
  color: white;
  font-weight: 600;
  z-index: 2000;
  max-width: 400px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.notification.success {
  background-color: #28a745;
}

.notification.error {
  background-color: #dc3545;
}

.close-btn {
  background: none;
  border: none;
  color: white;
  font-size: 18px;
  cursor: pointer;
  margin-left: 10px;
}

@media (max-width: 768px) {
  .add-form {
    grid-template-columns: 1fr;
  }
  
  .category-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 10px;
  }
  
  .category-actions {
    width: 100%;
    justify-content: flex-end;
  }
}
</style>
