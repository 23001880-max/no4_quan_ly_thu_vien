<template>
  <div id="app">
    <header class="app-header">
      <div class="container">
        <h1>Book Search System</h1>
      </div>
    </header>
    
    <main class="app-main">
      <div class="container">
        <BookSearchPage />
      </div>
    </main>
    
    <footer class="app-footer">
      <div class="container">
        <p>&copy; 2025 Book Search System. All rights reserved.</p>
      </div>
    </footer>
  </div>
</template>

<script setup lang="ts">
import BookSearchPage from '@/views/BookSearchPage.vue';
</script>

<style>
/* Global Styles */
:root {
  --primary-color: #4a90e2;
  --primary-hover: #3b7bc9;
  --secondary-color: #6c757d;
  --danger-color: #e53e3e;
  --success-color: #38a169;
  --light-color: #f8f9fa;
  --dark-color: #2c3e50;
  --border-color: #e2e8f0;
  --text-color: #2d3748;
  --text-muted: #718096;
  --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
  --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  --radius: 0.375rem;
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  line-height: 1.6;
  color: var(--text-color);
  background-color: #f0f2f5;
  margin: 0;
  padding: 0;
}

#app {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

.container {
  width: 100%;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1rem;
}

/* Header Styles */
.app-header {
  background-color: var(--dark-color);
  color: white;
  padding: 1rem 0;
  box-shadow: var(--shadow-md);
  position: sticky;
  top: 0;
  z-index: 100;
}

.app-header h1 {
  font-size: 1.5rem;
  font-weight: 600;
  margin: 0;
}

/* Main Content */
.app-main {
  flex: 1;
  padding: 2rem 0;
  background-color: #f8fafc;
}

/* Footer Styles */
.app-footer {
  background-color: var(--dark-color);
  color: #a0aec0;
  padding: 1.5rem 0;
  text-align: center;
  font-size: 0.875rem;
  margin-top: auto;
}

.app-footer p {
  margin: 0;
}

/* Utility Classes */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 0.5rem 1rem;
  border: none;
  border-radius: var(--radius);
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease-in-out;
  text-decoration: none;
}

.btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-primary {
  background-color: var(--primary-color);
  color: white;
}

.btn-primary:hover:not(:disabled) {
  background-color: var(--primary-hover);
  transform: translateY(-1px);
}

.btn-danger {
  background-color: var(--danger-color);
  color: white;
}

.btn-danger:hover:not(:disabled) {
  background-color: #c53030;
  transform: translateY(-1px);
}

.btn-secondary {
  background-color: var(--secondary-color);
  color: white;
}

.btn-secondary:hover:not(:disabled) {
  background-color: #5a6268;
  transform: translateY(-1px);
}

/* Form Elements */
input[type="text"],
input[type="number"],
select,
textarea {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border: 1px solid var(--border-color);
  border-radius: var(--radius);
  font-size: 0.875rem;
  transition: border-color 0.2s, box-shadow 0.2s;
}

input[type="text"]:focus,
input[type="number"]:focus,
select:focus,
textarea:focus {
  outline: none;
  border-color: var(--primary-color);
  box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.2);
}

/* Responsive Design */
@media (max-width: 768px) {
  .container {
    padding: 0 1rem;
  }
  
  .app-main {
    padding: 1rem 0;
  }
  
  .btn {
    padding: 0.5rem 0.75rem;
    font-size: 0.8125rem;
  }
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
