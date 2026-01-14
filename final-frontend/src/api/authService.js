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
      return {
        status: 401,
        message: "login id và password không đúng",
        data: null,
      };
    }
  },

  listPendingResets: async () => {
    try {
      const res = await api.get("/reset.php?action=list_pending");
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return {
        status: 404,
        message: "login id không tồn tại trong hệ thống",
        data: null,
      };
    }
  },

  requestReset: async (loginId) => {
    try {
      const body = new URLSearchParams();
      body.append("login_id", loginId);
      const res = await api.post(
        "/reset.php?action=request_reset_password",
        body,
        {
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
        }
      );
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return {
        status: 404,
        message: "login id không tồn tại trong hệ thống",
        data: null,
      };
    }
  },

  resetPassword: async ({ loginId, token, newPassword }) => {
    try {
      const body = new URLSearchParams();
      body.append("login_id", loginId);
      body.append("token", token);
      body.append("new_password", newPassword);
      const res = await api.post("/reset.php?action=reset_password", body, {
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
      });
      return res.data;
    } catch (err) {
      if (err.response) return err.response.data;
      return {
        status: 404,
        message: "login id không tồn tại trong hệ thống",
        data: null,
      };
    }
  },
};

export default authService;
