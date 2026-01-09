import api from "./axios";

const authService = {
  login: async ({ username, password }) => {
    try {
      const res = await api.post("/login.php", {
        login_id: username,
        password,
      });
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return { status: 500, message: "Lỗi kết nối server", data: null };
    }
  },

  listPendingResets: async () => {
    try {
      const res = await api.get("/reset.php?action=list_pending");
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return { status: 500, message: "Lỗi kết nối server", data: null };
    }
  },

  requestReset: async (loginId) => {
    try {
      const res = await api.post("/reset.php?action=request_reset_password", {
        login_id: loginId,
      });
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return { status: 500, message: "Lỗi kết nối server", data: null };
    }
  },

  resetPassword: async ({ loginId, token, newPassword }) => {
    try {
      const res = await api.post("/reset.php?action=reset_password", {
        login_id: loginId,
        token,
        new_password: newPassword,
      });
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return { status: 500, message: "Lỗi kết nối server", data: null };
    }
  },
};

export default authService;
