<template>
  <div class="complete-page">
    <div class="complete-container">
      <div class="success-icon">✓</div>
      <h2 class="success-message">{{ displayMessage }}</h2>
      <button @click="goToHome" class="btn btn-primary">
        Trở về trang chủ
      </button>
    </div>
  </div>
</template>

<script>
export default {
  name: "Complete",
  computed: {
    displayMessage() {
      // Get message from query params, or use default
      return (
        this.$route.query.message || "Bạn đã đăng ký thành công người dùng."
      );
    },
  },

  methods: {
    goToHome() {
      this.$router.push("/");
    },
  },

  mounted() {
    // Optional: Auto redirect after some time
    // setTimeout(() => {
    //   this.$router.push('/');
    // }, 5000);
  },
};
</script>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* PAGE WRAPPER */
.complete-page {
  min-height: 100vh;
  background: #ffffff;
  padding: 40px 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
}

/* COMPLETE CONTAINER */
.complete-container {
  width: 100%;
  max-width: 700px;
  background: white;
  border: 2px solid #e0e0e0;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  text-align: center;
  padding: 60px 30px;
}

/* SUCCESS ICON */
.success-icon {
  width: 80px;
  height: 80px;
  background: #4caf50;
  color: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 48px;
  margin: 0 auto 30px;
}

/* SUCCESS MESSAGE */
.success-message {
  font-size: 24px;
  color: #333;
  margin-bottom: 30px;
  font-weight: 500;
}

/* BUTTON */
.btn {
  border: none;
  padding: 12px 50px;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
  border-radius: 2px;
  transition: background 0.3s;
}

.btn-primary {
  background: #4285f4;
  color: white;
}

.btn-primary:hover {
  background: #3367d6;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .complete-container {
    padding: 40px 20px;
  }

  .success-icon {
    width: 60px;
    height: 60px;
    font-size: 36px;
  }

  .success-message {
    font-size: 20px;
  }
}
</style>
