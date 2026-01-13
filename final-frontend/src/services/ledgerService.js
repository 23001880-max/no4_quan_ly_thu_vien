import api from "../api/axios";

const LEDGER_API = "/ledger.php";

export const ledgerService = {
  // No9: Get Initial Data (Books and Users for selectbox)
  async getInitialData() {
    try {
      const response = await api.get(`${LEDGER_API}?action=no9_initial`);
      return response.data;
    } catch (error) {
      console.error("Error fetching initial data:", error);
      throw error;
    }
  },

  // No9: Search Transactions
  async searchTransactions(params) {
    try {
      const response = await api.post(
        `${LEDGER_API}?action=no9_search`,
        params
      );
      return response.data;
    } catch (error) {
      console.error("Error searching transactions:", error);
      throw error;
    }
  },

  // No9: Return Book
  async returnBook(transactionId) {
    try {
      const response = await api.post(`${LEDGER_API}?action=no9_return`, {
        transaction_id: transactionId,
      });
      return response.data;
    } catch (error) {
      console.error("Error returning book:", error);
      throw error;
    }
  },

  // No10: Advanced Search
  async searchLedger(params) {
    try {
      const response = await api.post(`${LEDGER_API}?action=search`, params);
      return response.data;
    } catch (error) {
      console.error("Error searching ledger:", error);
      throw error;
    }
  },
};
