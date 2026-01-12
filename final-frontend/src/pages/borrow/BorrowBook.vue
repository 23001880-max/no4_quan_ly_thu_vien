<script setup>
/**
 * BorrowBook.vue - No11
 * Màn hình Mượn sách
 */
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import borrowService from '../../api/borrowService';

const router = useRouter();

// Form data
const formData = ref({
    book_id: '',
    user_id: '',
    borrowed_date: '',
    return_plan_date: '',
    description: ''
});

// Dropdown data
const books = ref([]);
const users = ref([]);

// UI states
const loading = ref(false);
const loadingBooks = ref(false);
const loadingUsers = ref(false);
const errors = ref({});
const successMessage = ref('');
const showConfirmPopup = ref(false);
const selectedBookName = ref('');

// Load danh sách sách có thể mượn
const loadBooks = async () => {
    loadingBooks.value = true;
    try {
        const response = await borrowService.getAvailableBooks();
        if (response.status === 200) {
            books.value = response.data;
        }
    } catch (error) {
        console.error('Lỗi load sách:', error);
    } finally {
        loadingBooks.value = false;
    }
};

// Load danh sách người dùng có thể mượn
const loadUsers = async () => {
    loadingUsers.value = true;
    try {
        const response = await borrowService.getEligibleUsers();
        if (response.status === 200) {
            users.value = response.data;
        }
    } catch (error) {
        console.error('Lỗi load users:', error);
    } finally {
        loadingUsers.value = false;
    }
};

// Validate form
const validateForm = () => {
    errors.value = {};
    
    if (!formData.value.book_id) {
        errors.value.book_id = 'Hãy chọn sách';
    }
    
    if (!formData.value.user_id) {
        errors.value.user_id = 'Hãy chọn người dùng';
    }
    
    if (!formData.value.borrowed_date) {
        errors.value.borrowed_date = 'Hãy nhập ngày mượn';
    }
    
    if (!formData.value.return_plan_date) {
        errors.value.return_plan_date = 'Hãy nhập ngày trả';
    }
    
    // Kiểm tra ngày trả phải sau ngày mượn
    if (formData.value.borrowed_date && formData.value.return_plan_date) {
        if (formData.value.return_plan_date <= formData.value.borrowed_date) {
            errors.value.return_plan_date = 'Ngày trả phải sau ngày mượn';
        }
    }
    
    return Object.keys(errors.value).length === 0;
};

// Hiển thị popup confirm
const handleSubmit = () => {
    if (!validateForm()) {
        return;
    }
    
    // Lấy tên sách để hiển thị trong popup
    const selectedBook = books.value.find(b => b.id == formData.value.book_id);
    selectedBookName.value = selectedBook ? selectedBook.name : '';
    
    showConfirmPopup.value = true;
};

// Xác nhận mượn sách
const confirmBorrow = async () => {
    showConfirmPopup.value = false;
    loading.value = true;
    successMessage.value = '';
    
    try {
        const response = await borrowService.borrowBook({
            book_id: parseInt(formData.value.book_id),
            user_id: parseInt(formData.value.user_id),
            borrowed_date: formData.value.borrowed_date,
            return_plan_date: formData.value.return_plan_date,
            description: formData.value.description
        });
        
        if (response.status === 200) {
            successMessage.value = `Mượn sách thành công! Mã phiếu: ${response.data.transaction_id}`;
            
            // Reset form
            formData.value = {
                book_id: '',
                user_id: '',
                borrowed_date: '',
                return_plan_date: '',
                description: ''
            };
            
            // Reload danh sách sách (vì quantity đã giảm)
            await loadBooks();
        }
    } catch (error) {
        errors.value.submit = error.message || 'Có lỗi xảy ra khi mượn sách';
    } finally {
        loading.value = false;
    }
};

// Cancel popup
const cancelBorrow = () => {
    showConfirmPopup.value = false;
};

// Load data khi component mount
onMounted(() => {
    loadBooks();
    loadUsers();
});
</script>

<template>
    <div class="borrow-container">
        <h1 class="page-title">Mượn sách</h1>
        
        <!-- Success Message -->
        <div v-if="successMessage" class="alert alert-success">
            {{ successMessage }}
        </div>
        
        <!-- Error Message -->
        <div v-if="errors.submit" class="alert alert-error">
            {{ errors.submit }}
        </div>
        
        <!-- Form -->
        <form @submit.prevent="handleSubmit" class="borrow-form">
            <!-- Sách -->
            <div class="form-group">
                <label for="book_id">Sách <span class="required">*</span></label>
                <select 
                    id="book_id" 
                    v-model="formData.book_id"
                    :class="{ 'error': errors.book_id }"
                    :disabled="loadingBooks"
                >
                    <option value="">-- Chọn sách --</option>
                    <option 
                        v-for="book in books" 
                        :key="book.id" 
                        :value="book.id"
                    >
                        {{ book.name }} (Còn: {{ book.quantity }})
                    </option>
                </select>
                <span v-if="errors.book_id" class="error-message">{{ errors.book_id }}</span>
                <small class="hint">Chỉ đưa ra các loại sách có số lượng mượn &lt; số lượng sách có trong kho</small>
            </div>
            
            <!-- Người dùng -->
            <div class="form-group">
                <label for="user_id">Người dùng <span class="required">*</span></label>
                <select 
                    id="user_id" 
                    v-model="formData.user_id"
                    :class="{ 'error': errors.user_id }"
                    :disabled="loadingUsers"
                >
                    <option value="">-- Chọn người dùng --</option>
                    <option 
                        v-for="user in users" 
                        :key="user.id" 
                        :value="user.id"
                    >
                        {{ user.name }} ({{ user.identity_code }}) - {{ user.type_name }}
                    </option>
                </select>
                <span v-if="errors.user_id" class="error-message">{{ errors.user_id }}</span>
                <small class="hint">Chỉ đưa ra người dùng không có quyển sách nào đang mượn quá hạn</small>
            </div>
            
            <!-- Từ ngày (Ngày mượn) -->
            <div class="form-group">
                <label for="borrowed_date">Từ ngày <span class="required">*</span></label>
                <input 
                    type="date" 
                    id="borrowed_date" 
                    v-model="formData.borrowed_date"
                    :class="{ 'error': errors.borrowed_date }"
                />
                <span v-if="errors.borrowed_date" class="error-message">{{ errors.borrowed_date }}</span>
            </div>
            
            <!-- Đến ngày (Ngày trả dự kiến) -->
            <div class="form-group">
                <label for="return_plan_date">Đến ngày <span class="required">*</span></label>
                <input 
                    type="date" 
                    id="return_plan_date" 
                    v-model="formData.return_plan_date"
                    :class="{ 'error': errors.return_plan_date }"
                />
                <span v-if="errors.return_plan_date" class="error-message">{{ errors.return_plan_date }}</span>
            </div>
            
            <!-- Ghi chú (Optional) -->
            <div class="form-group">
                <label for="description">Ghi chú</label>
                <textarea 
                    id="description" 
                    v-model="formData.description"
                    rows="3"
                    placeholder="Nhập ghi chú (không bắt buộc)"
                ></textarea>
            </div>
            
            <!-- Submit Button -->
            <div class="form-actions">
                <button 
                    type="submit" 
                    class="btn btn-primary"
                    :disabled="loading"
                >
                    {{ loading ? 'Đang xử lý...' : 'Mượn sách' }}
                </button>
            </div>
        </form>
        
        <!-- Confirm Popup -->
        <div v-if="showConfirmPopup" class="popup-overlay">
            <div class="popup-content">
                <h3>Xác nhận mượn sách</h3>
                <p>Bạn có muốn mượn sách "{{ selectedBookName }}"?</p>
                <div class="popup-actions">
                    <button @click="cancelBorrow" class="btn btn-secondary">Cancel</button>
                    <button @click="confirmBorrow" class="btn btn-primary">OK</button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.borrow-container {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
}

.page-title {
    text-align: center;
    margin-bottom: 30px;
    color: #333;
}

.borrow-form {
    background: #fff;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
}

.required {
    color: #e74c3c;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
}

.form-group input.error,
.form-group select.error {
    border-color: #e74c3c;
}

.error-message {
    color: #e74c3c;
    font-size: 12px;
    margin-top: 5px;
    display: block;
}

.hint {
    color: #7f8c8d;
    font-size: 12px;
    margin-top: 5px;
    display: block;
    font-style: italic;
}

.form-actions {
    margin-top: 30px;
    text-align: center;
}

.btn {
    padding: 12px 30px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.btn-primary {
    background-color: #3498db;
    color: white;
}

.btn-primary:hover {
    background-color: #2980b9;
}

.btn-primary:disabled {
    background-color: #bdc3c7;
    cursor: not-allowed;
}

.btn-secondary {
    background-color: #95a5a6;
    color: white;
    margin-right: 10px;
}

.btn-secondary:hover {
    background-color: #7f8c8d;
}

.alert {
    padding: 15px;
    border-radius: 4px;
    margin-bottom: 20px;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

/* Popup Styles */
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.popup-content {
    background: white;
    padding: 30px;
    border-radius: 8px;
    max-width: 400px;
    width: 90%;
    text-align: center;
}

.popup-content h3 {
    margin-bottom: 15px;
    color: #333;
}

.popup-content p {
    margin-bottom: 25px;
    color: #666;
}

.popup-actions {
    display: flex;
    justify-content: center;
    gap: 10px;
}

/* Dark mode support */
@media (prefers-color-scheme: dark) {
    .borrow-form {
        background: #2c3e50;
    }
    
    .page-title,
    .form-group label {
        color: #ecf0f1;
    }
    
    .form-group input,
    .form-group select,
    .form-group textarea {
        background: #34495e;
        border-color: #4a6278;
        color: #ecf0f1;
    }
    
    .popup-content {
        background: #2c3e50;
    }
    
    .popup-content h3 {
        color: #ecf0f1;
    }
    
    .popup-content p {
        color: #bdc3c7;
    }
}
</style>
