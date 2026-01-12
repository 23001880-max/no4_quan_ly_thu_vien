import api from "./axios";

const LEDGER_API = "/ledger.php";

export default {
  // Lấy danh sách Sách và Người dùng cho ô Selectbox
  async getInitialData() {
    try {
      const response = await api.get(`${LEDGER_API}?action=initial`);
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi lấy dữ liệu khởi tạo" };
    }
  },

  // Gửi các bộ lọc lên để tìm kiếm
  async searchAdvanced(params) {
    try {
      const response = await api.post(`${LEDGER_API}?action=search`, params);
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi tìm kiếm" };
    }
  },
};
