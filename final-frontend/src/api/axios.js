import axios from "axios";

/**
 * axios.js - Cấu hình Axios dùng chung cho toàn dự án
 * Tích hợp: Tự động đính kèm Token và xử lý lỗi tập trung
 */

// 1. Khởi tạo instance với Base URL từ file .env (Chuẩn Vite)
// Giữ tên biến 'api' để không làm hỏng các file bookService.js, userService.js đã merge trước đó.
const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  headers: {
    "Content-Type": "application/json",
  },
  timeout: 10000, // Thêm timeout 10 giây từ bản của No.8 để tránh treo app
});

// Debug URL (Có thể xóa khi nộp bài)
console.log("Backend URL đang kết nối:", import.meta.env.VITE_API_BASE_URL);

// 2. Request Interceptor: Tự động chèn Token vào Header trước khi gửi API
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("token");
    if (token) {
      // Đính kèm Token theo chuẩn Bearer
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// 3. Response Interceptor: Xử lý lỗi tập trung từ Server trả về (401, 403, 500...)
api.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    if (error.response) {
      // Log lỗi ra console để dev dễ debug
      console.error("Lỗi API:", error.response.data);

      // Nếu lỗi 401 (Hết hạn token) hoặc 403 (Không có quyền)
      if (error.response.status === 401 || error.response.status === 403) {
        // Xóa sạch dấu vết đăng nhập cũ
        localStorage.removeItem("token");
        localStorage.removeItem("username");
        localStorage.removeItem("loginTime");

        // Chỉ chuyển hướng nếu không phải đang ở trang Login để tránh lặp vô hạn
        if (window.location.pathname !== "/login") {
          alert("Phiên đăng nhập đã hết hạn hoặc không hợp lệ. Vui lòng đăng nhập lại.");
          window.location.href = "/login";
        }
      }
    } else if (error.request) {
      console.error("Lỗi kết nối mạng (Network Error):", error.request);
    } else {
      console.error("Lỗi hệ thống:", error.message);
    }

    return Promise.reject(error);
  }
);

export default api;