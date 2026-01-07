import apiClient from './axios';

const BookService = {
  /**
   * Search for books with pagination and filters
   * @param {Object} params - Search parameters
   * @param {string} [params.keyword] - Search keyword
   * @param {string} [params.category] - Filter by category
   * @param {number} [params.page=1] - Page number
   * @param {number} [params.perPage=8] - Items per page
   * @returns {Promise<Object>} Search results
   */
  searchBooks: async ({ keyword, category, page = 1, perPage = 8 }) => {
    try {
      const params = {
        page,
        perPage,
        ...(keyword && { keyword }),
        ...(category && { category })
      };

      console.log('Sending request to /books.php with params:', params);
      const response = await apiClient.get('/books.php', { params });
      console.log('Raw API response:', response);
      
      // Handle the actual API response format
      if (response && response.status === 200 && response.data) {
        const booksData = response.data.books || [];
        const paginationData = response.data.pagination || {
          current_page: page,
          per_page: perPage,
          total: booksData.length,
          total_pages: Math.ceil(booksData.length / perPage) || 1
        };
        
        return {
          success: true,
          data: booksData,
          pagination: {
            currentPage: paginationData.current_page || page,
            perPage: paginationData.per_page || perPage,
            total: paginationData.total || booksData.length,
            totalPages: paginationData.total_pages || Math.ceil(booksData.length / perPage) || 1
          }
        };
      }
      
      // Fallback for other response formats
      if (Array.isArray(response)) {
        return {
          success: true,
          data: response,
          pagination: {
            currentPage: page,
            perPage: perPage,
            total: response.length,
            totalPages: Math.ceil(response.length / perPage) || 1
          }
        };
      }
      
      // If we get here, try to handle the response as a single book object
      if (response && typeof response === 'object') {
        return {
          success: true,
          data: [response],
          pagination: {
            current_page: 1,
            per_page: 1,
            total: 1,
            total_pages: 1
          }
        };
      }
      
      // If we can't handle the response, throw an error
      throw new Error('Unexpected response format from server');
    } catch (error) {
      console.error('Error searching books:', error);
      return {
        success: false,
        message: error.message || 'Failed to search books',
        error: error.data || error
      };
    }
  },

  /**
   * Get book by ID
   * @param {number|string} id - Book ID
   * @returns {Promise<Object>} Book data
   */
  getBookById: async (id) => {
    try {
      const response = await apiClient.get('/books.php', { params: { id } });
      if (response.success) {
        return {
          success: true,
          data: response.data
        };
      } else {
        throw new Error(response.message || 'Failed to fetch book');
      }
    } catch (error) {
      console.error('Error getting book:', error);
      return {
        success: false,
        message: error.message || 'Failed to get book',
        error: error.data || error
      };
    }
  },

  /**
   * Get all available categories
   * @returns {Promise<Object>} List of categories
   */
  getCategories: async () => {
    try {
      // First, get all books to extract unique categories
      const response = await apiClient.get('/books.php');

      // Extract unique categories from books
      const categories = new Set();
      if (response.success && response.data && Array.isArray(response.data.books)) {
        response.data.books.forEach(book => {
          if (book.category) {
            categories.add(book.category);
          }
        });
      }

      // Convert Set to array of objects with code and name
      const categoriesArray = Array.from(categories).map(category => ({
        code: category,
        name: category
      }));

      return {
        success: true,
        data: categoriesArray
      };
    } catch (error) {
      console.error('Error getting categories:', error);
      // Fallback to default categories if API fails
      return {
        success: true,
        data: [
          { code: 'IT', name: 'Information Technology' },
          { code: 'CS', name: 'Computer Science' },
          { code: 'MATH', name: 'Mathematics' },
          { code: 'PHYS', name: 'Physics' },
          { code: 'BIO', name: 'Biology' },
          { code: 'CHEM', name: 'Chemistry' },
        ]
      };
    }
  }
};

export default BookService;