<template>
  <div class="statistics-redirect">
    <p>Thống kê đã được tích hợp vào trang Home.</p>
    <router-link to="/">← Quay về trang chủ</router-link>
  </div>
</template>

<script setup>
/**
 * Statistics.vue
 * Module: Thống kê
 * Thành viên: No14
 * 
 * Lưu ý: Component thống kê chính đã được tích hợp vào Home.vue
 * File này chỉ để redirect nếu ai đó truy cập trực tiếp route /statistics
 */
</script>

<style scoped>
.statistics-redirect {
  text-align: center;
  padding: 50px;
  color: #888;
}

.statistics-redirect a {
  color: #646cff;
  text-decoration: none;
  margin-top: 20px;
  display: inline-block;
}

.statistics-redirect a:hover {
  text-decoration: underline;
}
</style>
