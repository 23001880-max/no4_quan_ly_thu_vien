import api from "./axios";

const authService = {
  login: async ({ username, password }) => {
    try {
      const res = await api.post("/login.php?action=login", {
        login_id: username,
        password,
      });
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return { status: 500, message: "Lỗi kết nối server", data: null };
    }
  },
};

export default authService;
