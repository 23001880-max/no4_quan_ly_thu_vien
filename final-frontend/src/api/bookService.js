import api from "./axios"; // Quay lại dùng 'api' đã thống nhất

/**
 * bookService.js
 * API service cho Module Sách
 * Thành viên: No3 (Search), No4 (Create), No5 (Edit/Update)
 */

const BOOK_API = "/books.php";
const LEDGER_API = "/ledger.php";

const bookService = {
  /**
   * No3 - Tìm kiếm sách
   * Hợp nhất: Giữ lại logic phân trang của No3 nhưng dùng chuẩn URL của Lead
   */
  async searchBooks(params) {
    try {
      // Đảm bảo truyền đủ action=search cho PHP Router
      const response = await api.get(`${BOOK_API}?action=search`, {
        params: {
          keyword: params.keyword,
          category: params.category,
          page: params.page || 1,
          perPage: params.perPage || 8,
        },
      });

      // Trả về data theo cấu trúc mà No3 mong đợi ở Component
      // Backend của mình trả về: { status: 200, data: { books: [], pagination: {} } }
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi kết nối server" };
    }
  },

  /**
   * No4 - Thêm sách mới (Giữ nguyên từ HEAD)
   */
  async createBook(formData) {
    try {
      const response = await api.post(`${BOOK_API}?action=create`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi kết nối server" };
    }
  },

  /**
   * No5 - Lấy thông tin chi tiết sách để sửa (Giữ nguyên từ HEAD)
   */
  async getBookDetail(bookId) {
    try {
      const response = await api.get(`${BOOK_API}?action=detail&id=${bookId}`);
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi lấy thông tin sách" };
    }
  },

  /**
   * No5 - Cập nhật thông tin sách (Giữ nguyên từ HEAD)
   */
  async updateBook(formData) {
    try {
      const response = await api.post(`${BOOK_API}?action=update`, formData, {
        headers: { "Content-Type": "multipart/form-data" },
      });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi cập nhật sách" };
    }
  },

  /**
   * No3 bổ sung: Lấy danh sách thể loại
   * Bạn có thể giữ lại hàm này để No3 đổ dữ liệu vào ô Selectbox Tìm kiếm
   */
  async getCategories() {
    // Tạm thời trả về static theo đúng danh sách No4 đã dùng ở trang Create
    return {
      success: true,
      data: [
        { code: "KHTN", name: "Khoa học" },
        { code: "VH", name: "Tiểu thuyết" },
        { code: "MANGA", name: "Manga" },
        { code: "SGK", name: "Sách giáo khoa" },
      ],
    };
  },

  /**
   * No3 - Xóa sách
   */
  async deleteBook(bookId) {
    try {
      const response = await api.delete(
        `${BOOK_API}?action=delete&id=${bookId}`
      );
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi khi xóa sách" };
    }
  },

  /**
   * No3 - Lấy danh sách sách đang được mượn
   */
  async getBorrowedBooks() {
    try {
      const response = await api.get(`${BOOK_API}?action=borrowed`);
      return response.data;
    } catch (error) {
      throw (
        error.response?.data || { message: "Lỗi khi kiểm tra sách đang mượn" }
      );
    }
  },

  /**
   * No12 - Lấy dữ liệu cho form search (books + users)
   * Endpoint: GET /ledger.php?action=initial
   */
  async getSearchOptions() {
    try {
      console.log("📡 [bookService] Calling getSearchOptions...");
      const response = await api.get(`${LEDGER_API}?action=initial`);
      console.log("✅ [bookService] getSearchOptions response:", response.data);
      return response.data;
    } catch (error) {
      console.error("❌ [bookService] getSearchOptions error:", error);
      throw error.response?.data || { message: "Lỗi lấy dữ liệu form" };
    }
  },

  /**
   * No12 - Tìm kiếm lịch sử mượn trả
   * Endpoint: GET /ledger.php?action=book-history&book_id=X&user_id=Y&page=Z
   */
  async searchBorrowHistory(filters) {
    try {
      console.log(
        "📡 [bookService] Calling searchBorrowHistory with filters:",
        filters
      );

      const response = await api.get(`${LEDGER_API}`, {
        params: {
          action: "book-history",
          book_id: filters.book_id || "",
          user_id: filters.user_id || "",
          page: filters.page || 1,
        },
      });

      console.log(
        "✅ [bookService] searchBorrowHistory response:",
        response.data
      );
      return response.data;
    } catch (error) {
      console.error("❌ [bookService] searchBorrowHistory error:", error);
      throw error.response?.data || { message: "Lỗi tìm kiếm" };
    }
  },
};

export default bookService;
