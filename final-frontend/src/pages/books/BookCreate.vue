<template>
	<div class="book-create-container">
		<!-- Màn hình 1: INPUT -->
		<div v-if="currentStep === 1" class="form-step">
			<div class="step-header">
				<div class="stepper" aria-label="Tiến trình">
					<div class="step" :class="{ current: currentStep === 1, done: currentStep > 1 }">
						<div class="step-circle">1</div>
						<div class="step-label">Nhập</div>
					</div>
					<div class="step-line" :class="{ done: currentStep > 1 }"></div>
					<div class="step" :class="{ current: currentStep === 2, done: currentStep > 2 }">
						<div class="step-circle">2</div>
						<div class="step-label">Xác nhận</div>
					</div>
					<div class="step-line" :class="{ done: currentStep > 2 }"></div>
					<div class="step" :class="{ current: currentStep === 3, done: currentStep > 3 }">
						<div class="step-circle">3</div>
						<div class="step-label">Hoàn tất</div>
					</div>
				</div>
				<h1 class="step-title">Đăng ký sách</h1>
				<p class="step-desc">Nhập thông tin và tải ảnh bìa (nếu có).</p>
			</div>

			<div class="form-content">
				<form @submit.prevent="goToConfirm">
					<!-- Tên sách -->
					<div class="form-row">
						<label for="name">Tên sách</label>
						<div class="input-wrapper">
							<input
								type="text"
								id="name"
								v-model="formData.name"
								required
								:class="{ 'error': errors.name }"
							/>
							<span class="error-message" v-if="errors.name">{{ errors.name }}</span>
						</div>
					</div>

					<!-- Thể loại -->
					<div class="form-row">
						<label for="category">Thể loại</label>
						<div class="input-wrapper">
							<select id="category" v-model="formData.category">
								<option value="">-- Chọn thể loại --</option>
								<option v-for="cat in categories" :key="cat.code" :value="cat.code">
									{{ cat.name }}
								</option>
							</select>
						</div>
					</div>

					<!-- Tác giả -->
					<div class="form-row">
						<label for="author">Tác giả</label>
						<div class="input-wrapper">
							<input
								type="text"
								id="author"
								v-model="formData.author"
								required
								:class="{ 'error': errors.author }"
							/>
							<span class="error-message" v-if="errors.author">{{ errors.author }}</span>
						</div>
					</div>

					<!-- Số lượng -->
					<div class="form-row">
						<label for="quantity">Số lượng</label>
						<div class="input-wrapper">
							<input
								type="number"
								id="quantity"
								v-model.number="formData.quantity"
								min="0"
								class="input-small"
								required
								:class="{ 'error': errors.quantity }"
							/>
							<span class="error-message" v-if="errors.quantity">{{ errors.quantity }}</span>
						</div>
					</div>

					<!-- Mô tả chi tiết -->
					<div class="form-row">
						<label for="description">Mô tả chi tiết</label>
						<div class="input-wrapper">
							<textarea
								id="description"
								v-model="formData.description"
								rows="5"
							></textarea>
						</div>
					</div>

					<!-- Avatar -->
					<div class="form-row avatar-row">
						<label for="avatar">Avatar</label>
						<div class="input-wrapper">
							<div class="file-input-container">
								<input
									type="file"
									id="avatar"
									@change="handleFileChange"
									accept="image/*"
									class="file-input"
								/>
								<div v-if="imagePreview" class="preview-right">
									<img :src="imagePreview" alt="Preview" class="image-preview" />
									<button type="button" @click="removeImage" class="btn-remove-preview">✕</button>
								</div>
							</div>
						</div>
					</div>

					<!-- Nút xác nhận -->
					<div class="form-actions">
						<button type="submit" class="btn-primary">Xác nhận</button>
					</div>
				</form>
			</div>
		</div>

		<!-- Màn hình 2: CONFIRM -->
		<div v-if="currentStep === 2" class="form-step">
			<div class="step-header">
				<div class="stepper" aria-label="Tiến trình">
					<div class="step" :class="{ current: currentStep === 1, done: currentStep > 1 }">
						<div class="step-circle">1</div>
						<div class="step-label">Nhập</div>
					</div>
					<div class="step-line" :class="{ done: currentStep > 1 }"></div>
					<div class="step" :class="{ current: currentStep === 2, done: currentStep > 2 }">
						<div class="step-circle">2</div>
						<div class="step-label">Xác nhận</div>
					</div>
					<div class="step-line" :class="{ done: currentStep > 2 }"></div>
					<div class="step" :class="{ current: currentStep === 3, done: currentStep > 3 }">
						<div class="step-circle">3</div>
						<div class="step-label">Hoàn tất</div>
					</div>
				</div>
				<h1 class="step-title">Xác nhận thông tin</h1>
				<p class="step-desc">Kiểm tra lại dữ liệu trước khi đăng ký.</p>
			</div>

			<div class="form-content confirm-view">
				<!-- Hiển thị thông tin -->
				<div class="confirm-row">
					<label>Tên sách</label>
					<div class="confirm-value">{{ formData.name }}</div>
				</div>

				<div class="confirm-row">
					<label>Thể loại</label>
					<div class="confirm-value">{{ getCategoryName(formData.category) }}</div>
				</div>

				<div class="confirm-row">
					<label>Tác giả</label>
					<div class="confirm-value">{{ formData.author }}</div>
				</div>

				<div class="confirm-row">
					<label>Số lượng</label>
					<div class="confirm-value">{{ formData.quantity }}</div>
				</div>

				<div class="confirm-row">
					<label>Mô tả chi tiết</label>
					<div class="confirm-value">{{ formData.description || '(Không có)' }}</div>
				</div>

				<div class="confirm-row" v-if="imagePreview">
					<label>Avatar</label>
					<div class="confirm-value">
						<img :src="imagePreview" alt="Preview" class="avatar-preview" />
					</div>
				</div>

				<!-- Nút hành động -->
				<div class="form-actions confirm-actions">
					<button type="button" @click="goBackToInput" class="btn-secondary">Sửa lại</button>
					<button type="button" @click="handleSubmit" class="btn-primary" :disabled="isSubmitting">
						{{ isSubmitting ? 'Đang xử lý...' : 'Đăng ký' }}
					</button>
				</div>
			</div>
		</div>

		<!-- Màn hình 3: COMPLETE -->
		<div v-if="currentStep === 3" class="form-step">
			<div class="step-header">
				<div class="stepper" aria-label="Tiến trình">
					<div class="step" :class="{ current: currentStep === 1, done: currentStep > 1 }">
						<div class="step-circle">1</div>
						<div class="step-label">Nhập</div>
					</div>
					<div class="step-line" :class="{ done: currentStep > 1 }"></div>
					<div class="step" :class="{ current: currentStep === 2, done: currentStep > 2 }">
						<div class="step-circle">2</div>
						<div class="step-label">Xác nhận</div>
					</div>
					<div class="step-line" :class="{ done: currentStep > 2 }"></div>
					<div class="step" :class="{ current: currentStep === 3, done: currentStep > 3 }">
						<div class="step-circle">3</div>
						<div class="step-label">Hoàn tất</div>
					</div>
				</div>
				<h1 class="step-title">Hoàn tất</h1>
				<p class="step-desc">Sách đã được đăng ký thành công.</p>
			</div>

			<div class="form-content complete-view">
				<div class="success-icon">✓</div>
				<h2>Bạn đã đăng ký thành công sách.</h2>
				<p class="book-name">{{ formData.name }}</p>
        
				<div class="complete-actions">
					<router-link to="/" class="btn-link">Trở về trang chủ</router-link>
					<button @click="resetAndAddNew" class="btn-primary">Thêm sách mới</button>
				</div>
			</div>
		</div>

		<!-- Toast notification -->
		<div v-if="notification.show" :class="['notification', notification.type]">
			{{ notification.message }}
		</div>
	</div>
</template>

<script>
import { ref, reactive } from 'vue';
import bookService from '@/api/bookService';

export default {
	name: 'BookCreate',
	setup() {
		const currentStep = ref(1);
    
		const formData = reactive({
			name: '',
			category: '',
			author: '',
			quantity: 0,
			avatar: null,
			description: ''
		});

		const errors = reactive({
			name: '',
			author: '',
			quantity: ''
		});

		const isSubmitting = ref(false);
		const imagePreview = ref(null);
    
		// Danh sách thể loại dùng chung (Single Source of Truth)
		const categories = [
			{ code: 'KHTN', name: 'Khoa học' },
			{ code: 'VH', name: 'Tiểu thuyết' },
			{ code: 'MANGA', name: 'Manga' },
			{ code: 'SGK', name: 'Sách giáo khoa' }
		];

		const notification = reactive({
			show: false,
			message: '',
			type: 'success'
		});

		const getCategoryName = (code) => {
			const category = categories.find(c => c.code === code);
			return category ? category.name : code;
		};

		const validateForm = () => {
			let isValid = true;
			errors.name = '';
			errors.author = '';
			errors.quantity = '';

			if (!formData.name.trim()) {
				errors.name = 'Tên sách không được để trống';
				isValid = false;
			}

			if (!formData.author.trim()) {
				errors.author = 'Tác giả không được để trống';
				isValid = false;
			}

			if (formData.quantity < 0) {
				errors.quantity = 'Số lượng phải lớn hơn hoặc bằng 0';
				isValid = false;
			}

			return isValid;
		};

		const handleFileChange = (event) => {
			const file = event.target.files[0];
			if (file) {
				if (file.size > 5 * 1024 * 1024) {
					showNotification('File ảnh không được vượt quá 5MB', 'error');
					event.target.value = '';
					return;
				}

				const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
				if (!allowedTypes.includes(file.type)) {
					showNotification('Chỉ chấp nhận file ảnh JPG, PNG, GIF', 'error');
					event.target.value = '';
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

		const removeImage = () => {
			formData.avatar = null;
			imagePreview.value = null;
			document.getElementById('avatar').value = '';
		};

		const showNotification = (message, type = 'success') => {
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
				formDataToSend.append('name', formData.name.trim());
				formDataToSend.append('category', formData.category);
				formDataToSend.append('author', formData.author.trim());
				formDataToSend.append('quantity', formData.quantity);
				formDataToSend.append('description', formData.description.trim());
        
				if (formData.avatar) {
					formDataToSend.append('avatar', formData.avatar);
				}

				const response = await bookService.createBook(formDataToSend);

				if (response.status === 201) {
					currentStep.value = 3;
					window.scrollTo(0, 0);
				} else {
					throw new Error(response.message);
				}
        
			} catch (error) {
				showNotification(error.message || 'Lỗi kết nối server', 'error');
				currentStep.value = 1;
			} finally {
				isSubmitting.value = false;
			}
		};

		const resetAndAddNew = () => {
			formData.name = '';
			formData.category = '';
			formData.author = '';
			formData.quantity = 0;
			formData.avatar = null;
			formData.description = '';
      
			errors.name = '';
			errors.author = '';
			errors.quantity = '';
      
			imagePreview.value = null;
			currentStep.value = 1;
			window.scrollTo(0, 0);
		};

		return {
			currentStep,
			formData,
			errors,
			categories,
			isSubmitting,
			imagePreview,
			notification,
			getCategoryName,
			handleFileChange,
			goToConfirm,
			goBackToInput,
			handleSubmit,
			resetAndAddNew,
			removeImage
		};
	}
};
</script>

<style scoped>
.book-create-container {
	min-height: 100vh;
	background: radial-gradient(1200px 600px at 20% 0%, rgba(66,133,244,0.12), transparent 60%),
			linear-gradient(180deg, #f6f8fb, #ffffff);
	padding: 48px 20px;
	display: flex;
	justify-content: center;
	align-items: flex-start;
}

.form-step {
	width: 100%;
	max-width: 700px;
	background: white;
	border: 1px solid rgba(15, 23, 42, 0.10);
	border-radius: 16px;
	overflow: hidden;
	box-shadow:
		0 12px 30px rgba(15, 23, 42, 0.08),
		0 2px 8px rgba(15, 23, 42, 0.06);
}

.step-header {
	background: linear-gradient(180deg, #ffffff, #f8fafc);
	padding: 22px 28px;
	border-bottom: 1px solid rgba(15, 23, 42, 0.08);
}

.step-title {
	font-size: 22px;
	font-weight: 700;
	color: #0f172a;
	margin: 12px 0 6px;
	letter-spacing: -0.01em;
}

.step-desc {
	margin: 0;
	color: #64748b;
	font-size: 14px;
}

.stepper {
	display: flex;
	align-items: center;
	gap: 10px;
}

.step {
	display: flex;
	align-items: center;
	gap: 10px;
}

.step-circle {
	width: 30px;
	height: 30px;
	border-radius: 999px;
	display: flex;
	align-items: center;
	justify-content: center;
	font-weight: 700;
	font-size: 13px;
	background: #e2e8f0;
	color: #334155;
	border: 1px solid rgba(15, 23, 42, 0.12);
}

.step-label {
	font-size: 12px;
	font-weight: 600;
	color: #64748b;
}

.step-line {
	flex: 1;
	height: 2px;
	min-width: 22px;
	background: rgba(15, 23, 42, 0.12);
	border-radius: 999px;
}

.step.current .step-circle {
	background: rgba(66, 133, 244, 0.12);
	border-color: rgba(66, 133, 244, 0.35);
	color: #1d4ed8;
}

.step.done .step-circle {
	background: rgba(34, 197, 94, 0.12);
	border-color: rgba(34, 197, 94, 0.35);
	color: #15803d;
}

.step.current .step-label {
	color: #1d4ed8;
}

.step.done .step-label {
	color: #15803d;
}

.step-line.done {
	background: rgba(34, 197, 94, 0.35);
}

.form-content {
	padding: 28px;
}

.form-row {
	display: grid;
	grid-template-columns: 150px 1fr;
	gap: 20px;
	margin-bottom: 20px;
	align-items: start;
}

.form-row label {
	font-weight: 500;
	color: #0f172a;
	padding-top: 10px;
	text-align: left;
}

.input-wrapper {
	width: 100%;
}

.form-row input[type="text"],
.form-row input[type="number"],
.form-row select,
.form-row textarea {
	width: 100%;
	padding: 12px 14px;
	border: 1px solid rgba(15, 23, 42, 0.14);
	background: #f8fafc;
	border-radius: 12px;
	font-size: 14px;
	color: #0f172a;
	font-family: inherit;
	transition: box-shadow 0.15s ease, border-color 0.15s ease, background 0.15s ease;
}

.form-row input:focus,
.form-row select:focus,
.form-row textarea:focus {
	outline: none;
	border-color: rgba(66, 133, 244, 0.8);
	background: #ffffff;
	box-shadow: 0 0 0 4px rgba(66, 133, 244, 0.14);
}

.form-row input.error {
	border-color: rgba(239, 68, 68, 0.9);
	box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.10);
}

.input-small {
	max-width: 150px;
}

.error-message {
	display: block;
	color: #ef4444;
	font-size: 12px;
	margin-top: 5px;
}

.form-row input[type="file"] {
	padding: 10px;
	background: #ffffff;
	border: 1px dashed rgba(15, 23, 42, 0.25);
	border-radius: 12px;
	max-width: 250px;
}

.form-row input[type="file"]::file-selector-button {
	margin-right: 10px;
	border: none;
	background: rgba(66, 133, 244, 0.12);
	color: #1d4ed8;
	padding: 8px 12px;
	border-radius: 10px;
	font-weight: 600;
	cursor: pointer;
}

.file-input-container {
	display: flex;
	align-items: flex-start;
	gap: 20px;
	flex-direction: row;
	justify-content: flex-end;
}

.file-input {
	flex-shrink: 0;
	max-width: 250px;
}

.preview-right {
	position: relative;
	display: inline-block;
}

.image-preview {
	width: 120px;
	height: 120px;
	object-fit: cover;
	border: 1px solid rgba(15, 23, 42, 0.12);
	border-radius: 14px;
	box-shadow: 0 6px 14px rgba(15, 23, 42, 0.10);
}

.btn-remove-preview {
	position: absolute;
	top: -8px;
	right: -8px;
	background: #f44336;
	color: white;
	border: none;
	border-radius: 50%;
	width: 24px;
	height: 24px;
	font-size: 14px;
	cursor: pointer;
	display: flex;
	align-items: center;
	justify-content: center;
	padding: 0;
	line-height: 1;
}

.btn-remove-preview:hover {
	background: #d32f2f;
}

.form-actions {
	margin-top: 40px;
	text-align: center;
}

.btn-primary {
	background: linear-gradient(180deg, #4f8cff, #2f6fe5);
	color: white;
	border: none;
	padding: 12px 46px;
	font-size: 16px;
	font-weight: 500;
	cursor: pointer;
	border-radius: 12px;
	transition: transform 0.12s ease, box-shadow 0.12s ease, background 0.3s;
	box-shadow: 0 10px 18px rgba(66, 133, 244, 0.18);
}

.btn-primary:hover:not(:disabled) {
	transform: translateY(-1px);
	box-shadow: 0 14px 22px rgba(66, 133, 244, 0.22);
}

.btn-primary:disabled {
	background: #9e9e9e;
	cursor: not-allowed;
}

.btn-secondary {
	background: #ffffff;
	color: white;
	color: #334155;
	border: 1px solid rgba(15, 23, 42, 0.14);
	padding: 12px 50px;
	font-size: 16px;
	font-weight: 500;
	cursor: pointer;
	border-radius: 12px;
	margin-right: 15px;
	transition: transform 0.12s ease, background 0.2s ease, box-shadow 0.12s ease;
}

.btn-secondary:hover {
	background: #f8fafc;
	transform: translateY(-1px);
	box-shadow: 0 10px 18px rgba(15, 23, 42, 0.08);
}

/* CONFIRM VIEW */
.confirm-view {
	padding: 30px;
}

.confirm-row {
	display: grid;
	grid-template-columns: 150px 1fr;
	gap: 20px;
	margin-bottom: 20px;
	padding-bottom: 15px;
	border-bottom: 1px solid #e0e0e0;
}

.confirm-row label {
	font-weight: 500;
	color: #666;
	padding-top: 5px;
}

.confirm-value {
	color: #333;
	padding: 5px 0;
	word-break: break-word;
}

.avatar-preview {
	max-width: 200px;
	max-height: 200px;
	border: 1px solid #d0d0d0;
}

.confirm-actions {
	margin-top: 40px;
	border-top: 2px solid #e0e0e0;
	padding-top: 30px;
}

/* COMPLETE VIEW */
.complete-view {
	text-align: center;
	padding: 60px 30px;
}

.success-icon {
	width: 80px;
	height: 80px;
	background: linear-gradient(180deg, #22c55e, #16a34a);
	color: white;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	font-size: 48px;
	margin: 0 auto 30px;
}

.complete-view h2 {
	font-size: 24px;
	color: #333;
	margin-bottom: 15px;
	font-weight: 500;
}

.book-name {
	font-size: 18px;
	color: #1d4ed8;
	font-weight: 500;
	margin-bottom: 40px;
}

.complete-actions {
	display: flex;
	gap: 15px;
	justify-content: center;
}

.btn-link {
	display: inline-block;
	padding: 12px 40px;
	color: #1d4ed8;
	text-decoration: none;
	border: 1px solid rgba(29, 78, 216, 0.40);
	border-radius: 12px;
	font-weight: 500;
	transition: all 0.3s;
}

.btn-link:hover {
	background: rgba(29, 78, 216, 0.10);
	color: white;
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
	box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

.notification.success {
	background: #4caf50;
}

.notification.error {
	background: #f44336;
}

/* RESPONSIVE */
@media (max-width: 768px) {
	.stepper {
		gap: 8px;
	}

	.step-label {
		display: none;
	}

	.form-row,
	.confirm-row {
		grid-template-columns: 1fr;
		gap: 10px;
	}

	.form-row label,
	.confirm-row label {
		padding-top: 0;
	}

	.complete-actions {
		flex-direction: column;
	}

	.btn-secondary {
		margin-right: 0;
		margin-bottom: 10px;
	}
}
</style>

