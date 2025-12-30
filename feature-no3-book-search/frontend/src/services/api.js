import axios from 'axios';

// Create axios instance with base URL
const api = axios.create({
  baseURL: 'http://localhost:8000/backend/api', // Update this with your actual API URL
  headers: {
    'Content-Type': 'application/json',
  },
});

// Add request interceptor for error handling
api.interceptors.response.use(
  (response) => response.data,
  (error) => {
    const errorMessage = error.response?.data?.message || 'An error occurred';
    return Promise.reject(errorMessage);
  }
);

export const bookService = {
  // In your bookService.js or api.js
  searchBooks(params) {
    return api.get('/search_books.php', { params })
      .then(response => response.data);  // This ensures we get the full response
  },

  // Add a new book
  addBook: async (bookData) => {
    const response = await api.post('/add_book.php', bookData);
    return response;
  },

  // Delete a book
  deleteBook: async (id) => {
    const response = await api.delete(`/delete_book.php/${id}`);
    return response;
  },

  // Get all categories
  getCategories: async () => {
    const response = await api.get('/categories.php');
    return response.categories || [];
  },
};

export default api;
