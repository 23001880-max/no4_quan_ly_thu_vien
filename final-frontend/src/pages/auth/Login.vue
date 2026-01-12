<template>
	<div class="login-outer">
		<div class="login-box">
			<h2>LOGIN</h2>
			<form @submit.prevent="handleLogin">
				<div class="form-row">
					<label for="username">Người dùng</label>
					<input v-model="username" id="username" type="text" :class="{ error: errors.username }" autocomplete="username" />
					<div v-if="errors.username" class="error-msg">{{ errors.username }}</div>
				</div>
				<div class="form-row">
					<label for="password">Password</label>
					<input v-model="password" id="password" type="password" :class="{ error: errors.password }" autocomplete="current-password" />
					<div v-if="errors.password" class="error-msg">{{ errors.password }}</div>
				</div>
				<div class="forgot-row">
					<a href="#" @click.prevent="goToReset">Quên password</a>
				</div>
				<div class="btn-row">
					<button type="submit" :disabled="loading">Đăng nhập</button>
				</div>
				<div class="btn-row">
					<button type="button" @click="goToRegister">Đăng ký</button>
				</div>
				<div v-if="errors.general" class="error-msg center">{{ errors.general }}</div>
			</form>
		</div>
	</div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useRouter } from 'vue-router';
import authService from '../../api/authService';

const username = ref('');
const password = ref('');
const loading = ref(false);
const errors = reactive({ username: '', password: '', general: '' });
const router = useRouter();

const validate = () => {
	errors.username = '';
	errors.password = '';
	errors.general = '';
	let valid = true;
	if (!username.value) {
		errors.username = 'Hãy nhập login id';
		valid = false;
	} else if (username.value.length < 4) {
		errors.username = 'Hãy nhập login id tối thiểu 4 ký tự';
		valid = false;
	}
	if (!password.value) {
		errors.password = 'Hãy nhập password';
		valid = false;
	} else if (password.value.length < 6) {
		errors.password = 'Hãy nhập login id tối thiểu 6 ký tự';
		valid = false;
	}
	return valid;
};

const handleLogin = async () => {
	if (!validate()) return;
	loading.value = true;
	errors.general = '';
	try {
		const res = await authService.login({ username: username.value, password: password.value });
		if (res.status === 200) {
			localStorage.setItem('token', res.data.token || '');
			localStorage.setItem('username', res.data.login_id || username.value);
			// Lưu thời gian login
			const now = new Date();
			const y = now.getFullYear();
			const m = String(now.getMonth() + 1).padStart(2, '0');
			const d = String(now.getDate()).padStart(2, '0');
			const h = String(now.getHours()).padStart(2, '0');
			const i = String(now.getMinutes()).padStart(2, '0');
			localStorage.setItem('loginTime', `${y}-${m}-${d} ${h}:${i}`);
			router.push('/');
		} else {
			if (res.status === 401) {
				errors.username = 'login id và password không đúng';
				errors.password = 'login id và password không đúng';
			} else {
				errors.general = res.message || 'Đăng nhập thất bại';
			}
		}
	} catch (e) {
		errors.general = 'Lỗi kết nối hoặc sai thông tin đăng nhập';
	} finally {
		loading.value = false;
	}
};

const goToReset = () => {
	router.push('/reset-password');
};

const goToRegister = () => {
	router.push('/users/create');
};
</script>

<style scoped>
/* Layout giống mẫu */
.login-outer {
	display: flex;
	align-items: flex-start;
	min-height: 100vh;
	background: #fff;
}
.login-box {
	margin: 40px auto;
	padding: 32px 36px 28px 36px;
	border: 1.5px solid #bfc5cc;
	border-radius: 4px;
	background: #fff;
	min-width: 350px;
	max-width: 400px;
	box-shadow: none;
}
.login-box h2 {
	font-size: 1.1rem;
	font-weight: 400;
	margin-bottom: 18px;
	margin-top: 0;
	letter-spacing: 1px;
	text-align: left;
}
.form-row {
	margin-bottom: 18px;
	display: flex;
	flex-direction: column;
	align-items: flex-start;
}
label {
	font-size: 1rem;
	margin-bottom: 6px;
	color: #222;
}
input[type="text"], input[type="password"] {
	width: 220px;
	height: 32px;
	background: #e5e7e9;
	border: 1px solid #bfc5cc;
	border-radius: 2px;
	padding: 0 8px;
	font-size: 1rem;
	color: #222;
}
input.error {
	border: 1.5px solid #ff6b6b;
}
.forgot-row {
	margin-bottom: 18px;
	text-align: left;
}
.forgot-row a {
	color: #222;
	font-size: 0.98rem;
	text-decoration: underline;
	cursor: pointer;
}
.btn-row {
	text-align: center;
	margin-bottom: 0.5em;
}
button[type="submit"] {
	background: #4a7fc1;
	color: #fff;
	border: none;
	border-radius: 4px;
	font-size: 1.1rem;
	font-weight: 500;
	padding: 8px 32px;
	margin-top: 8px;
	cursor: pointer;
	box-shadow: 0 2px 2px #0001;
	transition: background 0.2s;
}
button[type="submit"]:hover {
	background: #3566a3;
}
.error-msg {
	color: #d32f2f;
	font-size: 0.97rem;
	margin-top: 4px;
	margin-bottom: 0;
}

.center {
	text-align: center;
}
</style>

