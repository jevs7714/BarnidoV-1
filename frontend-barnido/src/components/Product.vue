<template>
  <div class="product-list">
    <h2 class="product-title">Products</h2>
    
    <!-- Loading State -->
    <div v-if="loading" class="loading-state">
      <div class="loading-spinner"></div>
      <p>Loading products...</p>
    </div>
    
    <!-- Error State -->
    <div v-else-if="error" class="error-state">
      <p class="error-message">{{ error }}</p>
      <button @click="fetchProducts" class="retry-btn">Retry</button>
    </div>
    
    <!-- Products Grid -->
    <div v-else-if="products.length > 0" class="products-grid">
      <div 
        v-for="product in products" 
        :key="product.id" 
        class="product-card"
      >
        <div class="product-header">
          <h3 class="product-name">{{ product.name }}</h3>
          <span class="product-id">#{{ product.id }}</span>
        </div>
        
        <!-- Show image if available -->
        <div v-if="product.image" class="product-image">
          <img :src="product.image" :alt="product.name" />
        </div>
        
        <!-- Show color if available -->
        <div v-if="product.color" class="product-color">
          <span class="color-label">Color:</span>
          <span class="color-value" :style="{ backgroundColor: product.color }"></span>
        </div>
        
        <p v-if="product.description" class="product-description">
          {{ product.description }}
        </p>
        
        <div class="product-meta">
          <span class="created-date">
            Created: {{ formatDate(product.created_at) }}
          </span>
          <span class="updated-date">
            Updated: {{ formatDate(product.updated_at) }}
          </span>
        </div>
        
        <div class="product-actions">
          <button @click="editProduct(product)" class="edit-btn">
            <span class="btn-icon">✏️</span>
            Edit
          </button>
          <button @click="deleteProduct(product.id)" class="delete-btn">
            <span class="btn-icon">🗑️</span>
            Delete
          </button>
        </div>
      </div>
    </div>
    
    <!-- Empty State -->
    <div v-else class="empty-state">
      <p>No products found.</p>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { productService } from '../services/api.js'

const emit = defineEmits(['edit-product'])

const products = ref([])
const loading = ref(true)
const error = ref(null)

const fetchProducts = async () => {
  try {
    loading.value = true
    error.value = null
    const data = await productService.getAllProducts()
    products.value = data
    console.log('Products loaded:', data)
  } catch (err) {
    error.value = err.message || 'Failed to fetch products'
    console.error('Error fetching products:', err)
  } finally {
    loading.value = false
  }
}

const editProduct = (product) => {
  // Emit event to parent component to open edit modal
  emit('edit-product', product)
}

const deleteProduct = async (productId) => {
  if (confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
    try {
      await productService.deleteProduct(productId)
      alert('Product deleted successfully!')
      // Refresh the product list
      await fetchProducts()
    } catch (error) {
      console.error('Error deleting product:', error)
      alert(`Failed to delete product: ${error.message}`)
    }
  }
}

// Expose the fetchProducts method to parent components
defineExpose({
  fetchProducts
})

const formatDate = (dateString) => {
  if (!dateString) return 'N/A'
  return new Date(dateString).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'short',
    day: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(() => {
  fetchProducts()
})
</script>

<style scoped>
.product-list {
  padding: 20px;
  max-width: 1200px;
  margin: 0 auto;
}

.product-title {
  text-align: center;
  color: #333;
  margin-bottom: 30px;
  font-size: 2.5rem;
  font-weight: 300;
}

/* Loading State */
.loading-state {
  text-align: center;
  padding: 60px 20px;
}

.loading-spinner {
  width: 50px;
  height: 50px;
  border: 4px solid #f3f3f3;
  border-top: 4px solid #3498db;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 20px;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Error State */
.error-state {
  text-align: center;
  padding: 40px 20px;
}

.error-message {
  color: #e74c3c;
  font-size: 1.1rem;
  margin-bottom: 20px;
}

.retry-btn {
  background: #3498db;
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 1rem;
  transition: background-color 0.2s ease;
}

.retry-btn:hover {
  background: #2980b9;
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #7f8c8d;
  font-size: 1.2rem;
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 20px;
}

.product-card {
  background: white;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  border: 1px solid #e1e5e9;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
}

.product-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}

.product-name {
  font-size: 1.5rem;
  font-weight: 600;
  color: #2c3e50;
  margin: 0;
}

.product-id {
  background: #3498db;
  color: white;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 0.875rem;
  font-weight: 500;
}

.product-image {
  margin: 16px 0;
  text-align: center;
}

.product-image img {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
  max-height: 200px;
  object-fit: cover;
}

.product-color {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 16px 0;
}

.color-label {
  font-size: 0.9rem;
  color: #7f8c8d;
  font-weight: 500;
}

.color-value {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  border: 2px solid #e1e5e9;
  display: inline-block;
}

.product-description {
  color: #7f8c8d;
  line-height: 1.6;
  margin: 16px 0;
  font-size: 1rem;
}

.product-meta {
  display: flex;
  flex-direction: column;
  gap: 8px;
  font-size: 0.875rem;
  color: #95a5a6;
  margin-top: 20px;
}

.created-date,
.updated-date {
  display: flex;
  align-items: center;
}

.created-date::before {
  content: "📅";
  margin-right: 8px;
}

.updated-date::before {
  content: "🔄";
  margin-right: 8px;
}

.product-actions {
  display: flex;
  gap: 12px;
  margin-top: 20px;
  padding-top: 16px;
  border-top: 1px solid #e1e5e9;
}

.edit-btn,
.delete-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  flex: 1;
  justify-content: center;
}

.edit-btn {
  background: #f8f9fa;
  color: #495057;
  border: 1px solid #dee2e6;
}

.edit-btn:hover {
  background: #e9ecef;
  border-color: #adb5bd;
  transform: translateY(-1px);
}

.delete-btn {
  background: #f8d7da;
  color: #721c24;
  border: 1px solid #f5c6cb;
}

.delete-btn:hover {
  background: #f1b0b7;
  border-color: #f1aeb5;
  transform: translateY(-1px);
}

.btn-icon {
  font-size: 1rem;
}

@media (max-width: 768px) {
  .products-grid {
    grid-template-columns: 1fr;
  }
  
  .product-card {
    padding: 20px;
  }
  
  .product-title {
    font-size: 2rem;
  }
}
</style> 
