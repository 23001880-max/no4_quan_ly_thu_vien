import api from "./axios";

/**
 * statisticsService.js
 * API service cho Module Thống kê
 * Thành viên: No14
 */

const STATISTICS_API = "/statistics.php";

const statisticsService = {
  /**
   * No14 - Lấy thống kê số lượt mượn theo từng sách
   * @param {number} limit - Số lượng sách tối đa cần lấy (mặc định 10)
   */
  async getBookBorrowCount(limit = 10) {
    try {
      const response = await api.get(`${STATISTICS_API}?action=book-borrow-count`, {
        params: { limit }
      });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi kết nối server" };
    }
  }
};

export default statisticsService;
