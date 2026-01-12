/**
 * Borrow Service - No11
 * API calls cho chức năng Mượn sách
 */

import api from './axios';

const BORROW_API = '/borrow.php';

const borrowService = {
    /**
     * Lấy danh sách sách có thể mượn (quantity > 0)
     */
    async getAvailableBooks() {
        try {
            const response = await api.get(`${BORROW_API}?action=get_books`);
            return response.data;
        } catch (error) {
            throw error.response?.data || { message: 'Lỗi kết nối server' };
        }
    },

    /**
     * Lấy danh sách người dùng có thể mượn (không quá hạn)
     */
    async getEligibleUsers() {
        try {
            const response = await api.get(`${BORROW_API}?action=get_users`);
            return response.data;
        } catch (error) {
            throw error.response?.data || { message: 'Lỗi kết nối server' };
        }
    },

    /**
     * Thực hiện mượn sách
     * @param {Object} data - { book_id, user_id, borrowed_date, return_plan_date, description }
     */
    async borrowBook(data) {
        try {
            const response = await api.post(
                `${BORROW_API}?action=borrow`,
                data,
                {
                    headers: {
                        'Content-Type': 'application/json'
                    }
                }
            );
            return response.data;
        } catch (error) {
            throw error.response?.data || { message: 'Lỗi kết nối server' };
        }
    }
};

export default borrowService;
