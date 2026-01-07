import axios from "axios";

/**
 * axios.js - Cấu hình Axios dùng chung cho toàn dự án
 * Tích hợp: Tự động đính kèm Token và xử lý lỗi tập trung
 */

// 1. Khởi tạo instance với Base URL từ file .env (Chuẩn Vite)
const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  headers: {
    "Content-Type": "application/json",
  },
  timeout: 10000, // Ngắt kết nối sau 10 giây nếu server không phản hồi
});

// Debug URL (Có thể xóa khi nộp bài)
console.log("Backend URL đang kết nối:", import.meta.env.VITE_API_BASE_URL);

// 2. Request Interceptor: Tự động chèn Token vào Header trước khi gửi API
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("token");
    if (token) {
      // Đính kèm Token theo chuẩn Bearer (Backend của bạn sẽ nhận qua $_SERVER['HTTP_AUTHORIZATION'])
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// 3. Response Interceptor: Xử lý lỗi tập trung từ Server trả về
api.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    if (error.response) {
      // Trường hợp Server trả về lỗi (4xx, 5xx)
      console.error("Lỗi API:", error.response.data);

      // Nếu lỗi 401 (Unauthorized) hoặc 403 (Forbidden)
      // Tự động xóa dữ liệu cũ và bắt người dùng Login lại
      if (error.response.status === 401 || error.response.status === 403) {
        localStorage.removeItem("token");
        localStorage.removeItem("username");
        localStorage.removeItem("loginTime");

        // Chỉ chuyển hướng nếu không phải đang ở trang Login
        if (window.location.pathname !== "/login") {
          alert("Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.");
          window.location.href = "/login";
        }
      }
    } else if (error.request) {
      // Trường hợp không kết nối được tới Server (Server chết hoặc sai URL)
      console.error("Lỗi kết nối mạng:", error.request);
    } else {
      console.error("Lỗi hệ thống:", error.message);
    }

    return Promise.reject(error);
  }
);

export default api;
