<template>
  <div class="new-product-section">
    <!-- New Product Button -->
    <button @click="showModal = true" class="new-product-btn">
      <span class="btn-icon">+</span>
      <span class="btn-text">New Product</span>
    </button>

    <!-- Modal Overlay -->
    <div v-if="showModal" class="modal-overlay" @click="closeModal">
      <div class="modal-content" @click.stop>
        <div class="modal-header">
          <h3>Add New Product</h3>
          <button @click="closeModal" class="close-btn">&times;</button>
        </div>
        
        <form @submit.prevent="handleSubmit" class="modal-form">
          <div class="form-group">
            <label for="name">Name *</label>
            <input 
              v-model="formData.name" 
              type="text" 
              id="name" 
              required 
              placeholder="Enter product name"
              :disabled="submitting"
            />
          </div>
          
          <div class="form-group">
            <label for="image">Image URL *</label>
            <input 
              v-model="formData.image" 
              type="url" 
              id="image" 
              required 
              placeholder="Enter image URL (e.g., https://example.com/image.jpg)"
              :disabled="submitting"
            />
          </div>
          
          <div class="form-group">
            <label for="description">Description</label>
            <textarea 
              v-model="formData.description" 
              id="description" 
              placeholder="Enter product description"
              rows="4"
              :disabled="submitting"
            ></textarea>
          </div>
          
          <div class="form-group">
            <label for="color">Color</label>
            <input 
              v-model="formData.color" 
              type="text" 
              id="color" 
              placeholder="Enter color (e.g., #ff0000 or 'red')"
              :disabled="submitting"
            />
          </div>
          
          <div class="form-actions">
            <button type="button" @click="closeModal" class="cancel-btn" :disabled="submitting">
              Cancel
            </button>
            <button type="submit" class="submit-btn" :disabled="submitting">
              <span v-if="submitting" class="loading-text">Creating...</span>
              <span v-else>Create Product</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { productService } from '../services/api.js'

const emit = defineEmits(['product-created'])

const showModal = ref(false)
const submitting = ref(false)
const formData = reactive({
  name: '',
  image: '',
  description: '',
  color: ''
})

const closeModal = () => {
  showModal.value = false
  // Reset form data
  formData.name = ''
  formData.image = ''
  formData.description = ''
  formData.color = ''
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
    
    // Create product via API
    const result = await productService.createProduct(formData)
    
    // Show success message
    alert('Product created successfully!')
    
    // Emit event to parent component to refresh the product list
    emit('product-created', result)
    
    // Close modal and reset form
    closeModal()
    
  } catch (error) {
    console.error('Error creating product:', error)
    alert(`Failed to create product: ${error.message}`)
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.new-product-section {
  margin-bottom: 30px;
  padding: 20px;
  padding-left: 40px;
}

.new-product-btn {
  display: flex;
  align-items: center;
  gap: 10px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 12px 24px;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.new-product-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
}

.btn-icon {
  font-size: 1.2rem;
  font-weight: bold;
}

.btn-text {
  font-size: 1rem;
}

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
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

.submit-btn:hover:not(:disabled) {
  transform: translateY(-1px);
  box-shadow: 0 6px 20px rgba(102, 126, 234, 0.6);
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
