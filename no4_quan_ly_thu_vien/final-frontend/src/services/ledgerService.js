import axios from "axios";

// Đặt base URL tạm thời - cần thống nhất với team về URL thực tế
// Giả sử API chạy ở localhost/final-api
const API_URL = "http://localhost/final-api"; 

export const ledgerService = {
  // No9: Get List
  async getLedgerList() {
    try {
      // Gọi đến router của PHP. Ví dụ: index.php?controller=ledger&action=no9_list
      // Cần verify lại routing của Backend.
      const response = await axios.get(`${API_URL}/index.php?controller=ledger&action=no9_list`);
      return response.data;
    } catch (error) {
      console.error("Error fetching ledger list:", error);
      throw error;
    }
  },

  // No10: Advanced Search (Placeholder)
  async searchLedger(params) {
    // To implement later
  }
};
