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
  timeout: 10000, // Thêm timeout 10 giây để tránh treo app
});

// Debug URL (Có thể xóa khi nộp bài)
console.log("Backend URL đang kết nối:", import.meta.env.VITE_API_BASE_URL);

// 2. Request Interceptor: Tự động chèn Token vào Header trước khi gửi API
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("token");
    if (token) {
      // Đính kèm Token theo chuẩn Bearer (Cần thiết cho bảo mật)
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

// 3. Response Interceptor: Xử lý thành công và lỗi tập trung
api.interceptors.response.use(
  (response) => {
    // Trả về trực tiếp response để các service (No3, No4, No5...) xử lý dữ liệu
    return response;
  },
  (error) => {
    if (error.response) {
      // Log lỗi ra console để dev dễ debug
      console.error("Lỗi API:", error.response.status, error.response.data);

      // Nếu lỗi 401 (Hết hạn token) hoặc 403 (Không có quyền)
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

      // Chuyển tiếp lỗi về cho Service xử lý tiếp nếu cần
      return Promise.reject({
        status: error.response.status,
        message: error.response.data?.message || "Có lỗi xảy ra từ máy chủ",
        data: error.response.data,
      });
    } else if (error.request) {
      console.error("Lỗi kết nối mạng (Network Error):", error.request);
      return Promise.reject({
        status: 0,
        message: "Không thể kết nối đến máy chủ",
      });
    } else {
      console.error("Lỗi hệ thống:", error.message);
      return Promise.reject({ status: -1, message: error.message });
    }
  }
);

export default api;
