import axios from "./axios";

/**
 * bookService.js
 * API service cho Module Sách
 * Thành viên: No3 (Search), No4 (Create), No5 (Edit/Update)
 */

const BOOK_API = "/books.php";

const bookService = {
  /**
   * No3 - Tìm kiếm sách
   * @param {Object} params - { keyword, category, page }
   */
  async searchBooks(params) {
    try {
      const response = await axios.get(`${BOOK_API}?action=search`, { params });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi kết nối server" };
    }
  },

  /**
   * No4 - Thêm sách mới
   * @param {FormData} formData - Bao gồm file ảnh
   */
  async createBook(formData) {
    try {
      const response = await axios.post(`${BOOK_API}?action=create`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi kết nối server" };
    }
  },

  /**
   * No5 - Lấy thông tin chi tiết sách để sửa
   * @param {number} bookId
   */
  async getBookDetail(bookId) {
    try {
      // Sửa lại đường dẫn khớp với Router PHP (ledger.php?action=detail&id=...)
      const response = await axios.get(
        `${BOOK_API}?action=detail&id=${bookId}`
      );
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi lấy thông tin sách" };
    }
  },

  /**
   * No5 - Cập nhật thông tin sách
   * @param {FormData} formData - Bao gồm ID sách và ảnh mới (nếu có)
   */
  async updateBook(formData) {
    try {
      // Sửa lại đường dẫn khớp với Router PHP (books.php?action=update)
      const response = await axios.post(`${BOOK_API}?action=update`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi cập nhật sách" };
    }
  },
};

export default bookService;
