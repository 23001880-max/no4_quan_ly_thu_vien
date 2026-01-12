/**
 * categoryService.js
 * API service for managing book categories
 * Handles CRUD operations for category management
 */

import api from './axios';

const CATEGORY_API = '/categories.php';

const categoryService = {
  /**
   * Get all categories
   */
  async getCategories() {
    try {
      const response = await api.get(`${CATEGORY_API}?action=list`);
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: 'Lỗi kết nối server' };
    }
  },

  /**
   * Add new category
   * @param {Object} category - { code, name }
   */
  async addCategory(category) {
    try {
      const response = await api.post(`${CATEGORY_API}?action=add`, category, {
        headers: {
          'Content-Type': 'application/json'
        }
      });
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: 'Lỗi kết nối server' };
    }
  },

  /**
   * Remove category by code
   * @param {string} code - Category code to remove
   */
  async removeCategory(code) {
    try {
      const response = await api.delete(`${CATEGORY_API}?action=remove&code=${encodeURIComponent(code)}`);
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: 'Lỗi kết nối server' };
    }
  },

  /**
   * Check if category is being used by books
   * @param {string} code - Category code to check
   */
  async checkCategoryUsage(code) {
    try {
      const response = await api.get(`${CATEGORY_API}?action=check_usage&code=${encodeURIComponent(code)}`);
      return response.data;
    } catch (error) {
      throw error.response?.data || { message: 'Lỗi kết nối server' };
    }
  },

  /**
   * Get category name by code
   * @param {string} code - Category code
   * @param {Array} categories - List of categories to search
   */
  getCategoryName(code, categories = []) {
    const category = categories.find((cat) => cat.code === code);
    return category ? category.name : code;
  }
};

export default categoryService;
