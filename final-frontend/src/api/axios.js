import axios from "axios";

/**
 * axios.js - Cấu hình Axios dùng chung cho toàn dự án
 * Tích hợp: Tự động đính kèm Token và xử lý lỗi tập trung
 */

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL,
  headers: {
    "Content-Type": "application/json",
  },
  timeout: 10000, 
});

console.log("Backend URL đang kết nối:", import.meta.env.VITE_API_BASE_URL);

api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem("token");
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => {
    return Promise.reject(error);
  }
);

api.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    if (error.response) {
      console.error("Lỗi API:", error.response.status, error.response.data);

      if (error.response.status === 401 || error.response.status === 403) {
        localStorage.removeItem("token");
        localStorage.removeItem("username");
        localStorage.removeItem("loginTime");

        if (window.location.pathname !== "/login") {
          alert("Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.");
          window.location.href = "/login";
        }
      }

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
