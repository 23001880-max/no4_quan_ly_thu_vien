import apiClient from "./axios";

/**
 * User Service
 * API calls for user-related operations
 * Used by: No 6 (Search), No 7 (Create), No 8 (Edit), No 13 (History)
 */

const userService = {
  /**
   * Check if identity_code exists
   * @param {String} identityCode - Identity code to check
   * @returns {Promise} API response
   */
  async checkIdentityCode(identityCode) {
    try {
      const response = await apiClient.get(
        `/users.php?action=check-id&identity_code=${encodeURIComponent(
          identityCode
        )}`
      );
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: "Lỗi kiểm tra ID" };
    }
  },

  /**
   * No 7: Create new user
   * @param {Object} userData - User data object
   * @param {File} avatarFile - Avatar image file
   * @returns {Promise} API response
   */
  async createUser(userData, avatarFile) {
    try {
      // Create FormData to handle file upload
      const formData = new FormData();
      formData.append("type", userData.type);
      formData.append("name", userData.name);
      formData.append("identity_code", userData.user_code);
      formData.append("description", userData.description);

      if (avatarFile) {
        formData.append("avatar", avatarFile);
      }

      // Send POST request
      const response = await apiClient.post(
        "users.php?action=create",
        formData,
        {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        }
      );

      return response.data;
    } catch (error) {
      // Re-throw error with message from server if available
      if (error.response && error.response.data) {
        throw new Error(
          error.response.data.message || "Lỗi khi tạo người dùng"
        );
      }
      throw new Error("Không thể kết nối đến server");
    }
  },

  /**
   * No 6: Search users
   * @param {Object} params - { type, keyword }
   * @returns {Promise} List of users
   */
  async searchUsers(params) {
    try {
      const response = await apiClient.get("users.php", {
        params: {
          action: "search",
          type: params.type,
          keyword: params.keyword,
        },
      });
      return response.data;
    } catch (error) {
      if (error.response && error.response.data) {
        throw new Error(error.response.data.message || "Lỗi khi tìm kiếm");
      }
      throw new Error("Không thể kết nối đến server");
    }
  },

  /**
   * No 6: Delete user
   * @param {number} id - User ID
   * @returns {Promise} API response
   */
  async deleteUser(id) {
    try {
      const response = await apiClient.post(`users.php?action=delete&id=${id}`);
      return response.data;
    } catch (error) {
      if (error.response && error.response.data) {
        throw new Error(
          error.response.data.message || "Lỗi khi xóa người dùng"
        );
      }
      throw new Error("Không thể kết nối đến server");
    }
  },

  /**
   * No 8: Get user by ID
   * @param {number} id - User ID
   * @returns {Promise} User data
   */
  async getUserById(id) {
    try {
      const response = await apiClient.get(`users.php?action=get&id=${id}`);
      return response.data;
    } catch (error) {
      if (error.response && error.response.data) {
        throw new Error(
          error.response.data.message || "Lỗi khi lấy thông tin người dùng"
        );
      }
      throw new Error("Không thể kết nối đến server");
    }
  },

  /**
   * No 8: Update user
   * @param {number} id - User ID
   * @param {Object} userData - User data object
   * @param {File} avatarFile - Avatar image file (optional)
   * @returns {Promise} API response
   */
  async updateUser(id, userData, avatarFile) {
    try {
      // Create FormData to handle file upload
      const formData = new FormData();
      formData.append("id", id);
      formData.append("type", userData.type);
      formData.append("name", userData.name);
      formData.append("identity_code", userData.user_code);
      formData.append("description", userData.description);
      formData.append("existing_avatar", userData.existing_avatar || "");

      if (avatarFile) {
        formData.append("avatar", avatarFile);
      }

      // Send POST request
      const response = await apiClient.post("users.php?action=edit", formData, {
        headers: {
          "Content-Type": "multipart/form-data",
        },
      });

      return response.data;
    } catch (error) {
      // Re-throw error with message from server if available
      if (error.response && error.response.data) {
        throw new Error(
          error.response.data.message || "Lỗi khi cập nhật người dùng"
        );
      }
      throw new Error("Không thể kết nối đến server");
    }
  },

  /**
   * No 13: Get user borrow history
   * @param {number} userId - User ID
   * @param {Object} params - { page, limit, returned, from_date, to_date, q }
   * @returns {Promise} Borrow history data
   */
  // ===== NO13 META =====
  async getHistoryMeta() {
    try {
      const response = await apiClient.get("users.php", {
        params: { action: "history_meta" },
      });
      return response; // axios response
    } catch (error) {
      if (error.response && error.response.data) {
        throw new Error(error.response.data.message || "Lỗi lấy meta No13");
      }
      throw new Error("Không thể kết nối đến server");
    }
  },

  // ===== NO13 HISTORY =====
  async getUserBorrowHistory(params = {}) {
    try {
      const response = await apiClient.get("users.php", {
        params: {
          action: "history",
          book_id: params.book_id ?? "",
          user_id: params.user_id ?? "",
        },
      });
      return response; // axios response
    } catch (error) {
      if (error.response && error.response.data) {
        throw new Error(
          error.response.data.message || "Lỗi khi lấy lịch sử mượn người dùng"
        );
      }
      throw new Error("Không thể kết nối đến server");
    }
  },
};

export default userService;
