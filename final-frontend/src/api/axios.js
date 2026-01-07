import axios from 'axios';

const api = axios.create({
	baseURL: 'http://localhost/final-api/', // Đổi lại nếu backend chạy port khác
	headers: {
		'Content-Type': 'application/json',
	},
});

export default api;
