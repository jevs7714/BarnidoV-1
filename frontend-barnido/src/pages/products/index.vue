<template>
  <div class="products-page">
    <NewProductModal @product-created="handleProductCreated" />
    <Product ref="productComponent" @edit-product="handleEditProduct" />
    <EditProductModal 
      :show-modal="showEditModal" 
      :product="editingProduct" 
      @close="closeEditModal"
      @product-updated="handleProductUpdated"
    />
  </div>
</template>

<script setup>
import Product from '../../components/Product.vue'
import NewProductModal from '../../components/NewProductModal.vue'
import EditProductModal from '../../components/EditProductModal.vue'
import { ref } from 'vue'

const productComponent = ref(null)
const showEditModal = ref(false)
const editingProduct = ref({})

const handleProductCreated = () => {
  // Refresh the product list when a new product is created
  if (productComponent.value && productComponent.value.fetchProducts) {
    productComponent.value.fetchProducts()
  }
}

const handleEditProduct = (product) => {
  editingProduct.value = product
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  editingProduct.value = {}
}

const handleProductUpdated = () => {
  // Refresh the product list when a product is updated
  if (productComponent.value && productComponent.value.fetchProducts) {
    productComponent.value.fetchProducts()
  }
  closeEditModal()
}
</script>

<style scoped>
.products-page {
  min-height: 100vh;
  background: linear-gradient(135deg,rgb(26, 56, 102) 0%, #c3cfe2 100%);
}
</style> 
