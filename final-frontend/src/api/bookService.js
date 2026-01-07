import axios from "./axios";

/**
 * bookService.js
 * API service cho các chức năng liên quan đến sách
 * Người làm: No3, No4, No5, No12
 */

const BOOK_API = "/books.php";

const bookService = {
  /**
   * No4 - Thêm sách mới
   * @param {FormData} formData - Dữ liệu form (bao gồm cả file ảnh nếu có)
   * @returns {Promise} Response từ server
   */
  async createBook(formData) {
    try {
      const response = await axios.post(`${BOOK_API}?action=create`, formData, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
      });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi kết nối server" };
    }
  },
};

export default bookService;
