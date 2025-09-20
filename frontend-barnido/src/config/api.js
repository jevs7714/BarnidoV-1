export const API_CONFIG = {
  // Change this to match your Laravel backend URL
  BASE_URL: 'http://localhost:8000/api',
  
  // API endpoints
  ENDPOINTS: {
    PRODUCTS: {
      GET_ALL: '/get-all-product',
      GET_BY_ID: '/product',
      CREATE: '/create-product',
      UPDATE: '/update-product',
      DELETE: '/delete-product'
    }
  }
}
