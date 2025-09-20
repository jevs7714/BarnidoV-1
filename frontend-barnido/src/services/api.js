import axios from 'axios'
import { API_CONFIG } from '../config/api.js'

// Create axios instance with base configuration
const api = axios.create({
  baseURL: API_CONFIG.BASE_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  }
})

// Request interceptor for logging
api.interceptors.request.use(
  (config) => {
    console.log('API Request:', config.method?.toUpperCase(), config.url)
    return config
  },
  (error) => {
    return Promise.reject(error)
  }
)

// Response interceptor for error handling
api.interceptors.response.use(
  (response) => {
    console.log('API Response:', response.status, response.config.url)
    return response
  },
  (error) => {
    console.error('API Error:', error.response?.status, error.response?.data)
    return Promise.reject(error)
  }
)

export const productService = {
  // Get all products
  async getAllProducts() {
    try {
      const response = await api.get('/get-all-product')
      return response.data
    } catch (error) {
      throw new Error(error.response?.data?.message || 'Failed to fetch products')
    }
  },

  // Get product by ID
  async getProduct(id) {
    try {
      const response = await api.get(`/product/${id}`)
      return response.data
    } catch (error) {
      throw new Error(error.response?.data?.message || 'Failed to fetch product')
    }
  },

  // Create new product
  async createProduct(productData) {
    try {
      const response = await api.post('/create-product', productData)
      return response.data
    } catch (error) {
      throw new Error(error.response?.data?.message || 'Failed to create product')
    }
  },

  // Update product
  async updateProduct(id, productData) {
    try {
      const response = await api.put(`/update-product/${id}`, productData)
      return response.data
    } catch (error) {
      throw new Error(error.response?.data?.message || 'Failed to update product')
    }
  },

  // Delete product
  async deleteProduct(id) {
    try {
      const response = await api.delete(`/delete-product/${id}`)
      return response.data
    } catch (error) {
      throw new Error(error.response?.data?.message || 'Failed to delete product')
    }
  }
}

export default api
