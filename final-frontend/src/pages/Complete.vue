<template>
  <div class="complete-container">
    <div class="complete-wrapper">
      <h2 class="complete-title">1(3) COMPLETE</h2>

      <div class="complete-content">
        <p class="success-message">
          {{ displayMessage }}
        </p>

        <router-link to="/" class="home-link"> Trở về trang chủ </router-link>
      </div>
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

  mounted() {
    // Optional: Auto redirect after some time
    // setTimeout(() => {
    //   this.$router.push('/');
    // }, 5000);
  },
};
</script>

<style scoped>
.complete-container {
  max-width: 800px;
  margin: 50px auto;
  padding: 20px;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 400px;
}

.complete-wrapper {
  background: white;
  border: 2px solid #333;
  padding: 50px;
  border-radius: 4px;
  width: 100%;
  text-align: center;
}

.complete-title {
  font-size: 18px;
  font-weight: bold;
  margin-bottom: 40px;
  color: #333;
  text-align: left;
}

.complete-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 30px;
  padding: 40px 20px;
}

.success-message {
  font-size: 16px;
  color: #333;
  line-height: 1.6;
  margin: 0;
}

.home-link {
  color: #2d6a7a;
  text-decoration: underline;
  font-size: 15px;
  cursor: pointer;
  transition: color 0.3s;
}

.home-link:hover {
  color: #1d5a6a;
}
</style>
