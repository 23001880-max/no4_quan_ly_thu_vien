<template>
  <router-link to="/" class="home-button" title="Về trang chủ">
    <svg
      xmlns="http://www.w3.org/2000/svg"
      width="20"
      height="20"
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      stroke-width="2"
      stroke-linecap="round"
      stroke-linejoin="round"
    >
      <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
      <polyline points="9 22 9 12 15 12 15 22"></polyline>
    </svg>
    <span>Trang chủ</span>
  </router-link>
</template>

<script setup>
// Component nút trang chủ
</script>

<style scoped>
.home-button {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 10px 18px;
  background: linear-gradient(135deg, #4a7ba7 0%, #3b6fb4 100%);
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: 600;
  font-size: 14px;
  transition: all 0.3s ease;
  box-shadow: 0 2px 8px rgba(74, 123, 167, 0.3);
  border: none;
  cursor: pointer;
}

.home-button:hover {
  background: linear-gradient(135deg, #3b6fb4 0%, #2d5a8f 100%);
  box-shadow: 0 4px 12px rgba(74, 123, 167, 0.4);
  transform: translateY(-2px);
  text-decoration: none;
  color: white;
}

.home-button:active {
  transform: translateY(0);
  box-shadow: 0 2px 6px rgba(74, 123, 167, 0.3);
}

.home-button svg {
  flex-shrink: 0;
}
</style>
