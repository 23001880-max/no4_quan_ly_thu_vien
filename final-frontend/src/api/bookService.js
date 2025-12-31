
// bookService.js - No5 Book Edit Functions
import axios from './axios';

/**
 * No5 - Lấy thông tin sách theo ID để edit
 * @param {number} bookId - ID của sách cần lấy
 * @returns {Promise} Response từ API
 */
export const no5_getBookById = async (bookId) => {
  try {
    const response = await axios.get(`/books/edit/${bookId}`);
    return response.data;
  } catch (error) {
    console.error('Error fetching book by ID:', error);
    throw error;
  }
};

/**
 * No5 - Cập nhật thông tin sách
 * @param {FormData} formData - Dữ liệu form bao gồm cả file avatar
 * @returns {Promise} Response từ API
 */
export const no5_updateBook = async (formData) => {
  try {
    const response = await axios.post('/books/update', formData, {
      headers: {
        'Content-Type': 'multipart/form-data'
      }
    });
    return response.data;
  } catch (error) {
    console.error('Error updating book:', error);
    throw error;
  }
};