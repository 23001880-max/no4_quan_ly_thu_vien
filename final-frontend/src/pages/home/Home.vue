<template>
	<div class="home-outer">
		<div class="home-box">
			<div class="login-info">
				<div>Tên login: <b>{{ username }}</b></div>
				<div>Thời gian login: {{ loginTime }}</div>
			</div>
			<div class="menu-table">
				<div class="menu-row menu-header">
					<div>Phòng học</div>
					<div>Người dùng</div>
					<div>Sách</div>
					<div>Mượn/Trả sách</div>
				</div>
				<div class="menu-row">
					<div><a href="#">Tìm kiếm</a></div>
					<div><a href="#">Tìm kiếm</a></div>
					<div><a href="#">Tìm kiếm</a></div>
					<div><a href="#">Tìm kiếm</a></div>
				</div>
				<div class="menu-row">
					<div><a href="#">Thêm mới</a></div>
					<div><a href="#">Thêm mới</a></div>
					<div><a href="#">Thêm mới</a></div>
					<div><a href="#">Thêm mới</a></div>
				</div>
			</div>
		</div>
	</div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const username = ref(localStorage.getItem('username') || '');
const loginTime = ref(localStorage.getItem('loginTime') || '');

onMounted(() => {
	// Nếu chưa login thì redirect về login
	if (!localStorage.getItem('token')) {
		router.push('/login');
	}
	// Nếu chưa có loginTime thì set
	if (!loginTime.value) {
		const now = new Date();
		const y = now.getFullYear();
		const m = String(now.getMonth() + 1).padStart(2, '0');
		const d = String(now.getDate()).padStart(2, '0');
		const h = String(now.getHours()).padStart(2, '0');
		const i = String(now.getMinutes()).padStart(2, '0');
		loginTime.value = `${y}-${m}-${d} ${h}:${i}`;
		localStorage.setItem('loginTime', loginTime.value);
	}
});
</script>

<style scoped>
.home-container {
	max-width: 700px;
	margin: 60px auto;
	padding: 2em;
	background: #23272f;
	border-radius: 12px;
	box-shadow: 0 2px 12px #0005;
	color: #fff;
}
.user-info {
	display: flex;
	align-items: center;
	justify-content: space-between;
	margin-bottom: 2em;
}
.home-content {
	margin-top: 2em;
}
button {
	background: #646cff;
	color: #fff;
	border: none;
	padding: 0.5em 1.2em;
	border-radius: 6px;
	cursor: pointer;
	font-size: 1em;
}
button:hover {
	background: #535bf2;
}
</style>
