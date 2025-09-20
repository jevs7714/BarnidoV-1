<template>
  <div v-if="showModal" class="modal-overlay" @click="closeModal">
    <div class="modal-content" @click.stop>
      <div class="modal-header">
        <h3>Edit Product</h3>
        <button @click="closeModal" class="close-btn">&times;</button>
      </div>
      
      <form @submit.prevent="handleSubmit" class="modal-form">
        <div class="form-group">
          <label for="edit-name">Name *</label>
          <input 
            v-model="formData.name" 
            type="text" 
            id="edit-name" 
            required 
            placeholder="Enter product name"
            :disabled="submitting"
          />
        </div>
        
        <div class="form-group">
          <label for="edit-image">Image URL *</label>
          <input 
            v-model="formData.image" 
            type="url" 
            id="edit-image" 
            required 
            placeholder="Enter image URL (e.g., https://example.com/image.jpg)"
            :disabled="submitting"
          />
        </div>
        
        <div class="form-group">
          <label for="edit-description">Description</label>
          <textarea 
            v-model="formData.description" 
            id="edit-description" 
            placeholder="Enter product description"
            rows="4"
            :disabled="submitting"
          ></textarea>
        </div>
        
        <div class="form-group">
          <label for="edit-color">Color</label>
          <input 
            v-model="formData.color" 
            type="text" 
            id="edit-color" 
            placeholder="Enter color (e.g., #ff0000 or 'red')"
            :disabled="submitting"
          />
        </div>
        
        <div class="form-actions">
          <button type="button" @click="closeModal" class="cancel-btn" :disabled="submitting">
            Cancel
          </button>
          <button type="submit" class="submit-btn" :disabled="submitting">
            <span v-if="submitting" class="loading-text">Updating...</span>
            <span v-else>Update Product</span>
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, watch } from 'vue'
import { productService } from '../services/api.js'

const props = defineProps({
  showModal: {
    type: Boolean,
    default: false
  },
  product: {
    type: Object,
    default: () => ({})
  }
})

const emit = defineEmits(['close', 'product-updated'])

const submitting = ref(false)
const formData = reactive({
  name: '',
  image: '',
  description: '',
  color: ''
})

// Watch for product changes and populate form
watch(() => props.product, (newProduct) => {
  if (newProduct && Object.keys(newProduct).length > 0) {
    formData.name = newProduct.name || ''
    formData.image = newProduct.image || ''
    formData.description = newProduct.description || ''
    formData.color = newProduct.color || ''
  }
}, { immediate: true })

const closeModal = () => {
  emit('close')
}

const handleSubmit = async () => {
  try {
    submitting.value = true
    
    // Validate required fields
    if (!formData.name || !formData.image) {
      alert('Name and Image URL are required fields')
      return
    }
    
    // Validate image URL format
    try {
      new URL(formData.image)
    } catch {
      alert('Please enter a valid image URL')
      return
    }
    
    // Update product via API
    const result = await productService.updateProduct(props.product.id, formData)
    
    // Show success message
    alert('Product updated successfully!')
    
    // Emit event to parent component to refresh the product list
    emit('product-updated', result)
    
    // Close modal
    closeModal()
    
  } catch (error) {
    console.error('Error updating product:', error)
    alert(`Failed to update product: ${error.message}`)
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
/* Modal Styles */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
  backdrop-filter: blur(5px);
}

.modal-content {
  background: white;
  border-radius: 12px;
  padding: 0;
  width: 90%;
  max-width: 500px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(-50px) scale(0.9);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 24px 24px 0 24px;
  border-bottom: 1px solid #e1e5e9;
  margin-bottom: 24px;
}

.modal-header h3 {
  margin: 0;
  color: #2c3e50;
  font-size: 1.5rem;
  font-weight: 600;
}

.close-btn {
  background: none;
  border: none;
  font-size: 1.5rem;
  color: #95a5a6;
  cursor: pointer;
  padding: 0;
  width: 30px;
  height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.2s ease;
}

.close-btn:hover {
  background: #f8f9fa;
  color: #2c3e50;
}

.modal-form {
  padding: 0 24px 24px 24px;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  color: #2c3e50;
  font-weight: 500;
  font-size: 0.9rem;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #e1e5e9;
  border-radius: 8px;
  font-size: 1rem;
  transition: border-color 0.2s ease;
  box-sizing: border-box;
  color: #2c3e50;
  background-color: white;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #667eea;
}

.form-group input:disabled,
.form-group textarea:disabled {
  background-color: #f8f9fa;
  color: #6c757d;
  cursor: not-allowed;
}

.form-group textarea {
  resize: vertical;
  min-height: 100px;
}

.form-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
  margin-top: 30px;
}

.cancel-btn {
  padding: 12px 24px;
  border: 2px solid #e1e5e9;
  background: white;
  color: #6c757d;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.cancel-btn:hover:not(:disabled) {
  background: #f8f9fa;
  border-color: #adb5bd;
}

.cancel-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.submit-btn {
  padding: 12px 24px;
  border: none;
  background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
  color: white;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);
}

.submit-btn:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(40, 167, 69, 0.6);
}

.submit-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
  transform: none;
}

.loading-text {
  display: inline-block;
  animation: pulse 1.5s ease-in-out infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.7; }
}

/* Responsive Design */
@media (max-width: 768px) {
  .modal-content {
    width: 95%;
    margin: 20px;
  }
  
  .form-actions {
    flex-direction: column;
  }
  
  .form-actions button {
    width: 100%;
  }
}
</style>
