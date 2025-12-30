import { createApp } from 'vue';
import App from './App.vue';
import axios from 'axios';
import router from './router';

// Set axios defaults
axios.defaults.baseURL = 'http://localhost/backend/api';
axios.defaults.headers.common['Content-Type'] = 'application/json';
axios.defaults.headers.common['Accept'] = 'application/json';

// Add a request interceptor
axios.interceptors.request.use(
  config => {
    // You can add auth tokens here if needed
    // config.headers.Authorization = `Bearer ${token}`;
    return config;
  },
  error => {
    return Promise.reject(error);
  }
);

// Add a response interceptor
axios.interceptors.response.use(
  response => {
    return response.data;
  },
  error => {
    const errorMessage = error.response?.data?.message || 'An error occurred';
    console.error('API Error:', errorMessage);
    return Promise.reject(errorMessage);
  }
);

// Create the app instance
const app = createApp(App);

// Use the router
app.use(router);

// Global error handler
app.config.errorHandler = (err, vm, info) => {
  console.error('Vue error:', err);
  console.error('Error info:', info);};

// Mount the app
app.mount('#app');
