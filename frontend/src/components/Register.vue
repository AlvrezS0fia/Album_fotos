<template>
  <div class="auth-page">
    <div class="auth-container">
      
      <div class="auth-header">
        <img src="/src/assets/logo.png" alt="Logo" class="auth-logo" />
        <h1>Crear cuenta</h1>
        <p>Regístrate para guardar tus fotos</p>
      </div>

      <form @submit.prevent="handleRegister" class="auth-form">
        <div class="form-group">
          <label>Nombre</label>
          <input 
            v-model="nombre" 
            type="text" 
            placeholder="Tu nombre"
            required
          />
        </div>

        <div class="form-group">
          <label>Email</label>
          <input 
            v-model="email" 
            type="email" 
            placeholder="tu@email.com"
            required
          />
        </div>

        <div class="form-group">
          <label>Contraseña</label>
          <input 
            v-model="password" 
            type="password" 
            placeholder="Mínimo 6 caracteres"
            required
          />
        </div>

        <div v-if="error" class="auth-error">{{ error }}</div>

        <button type="submit" class="btn-auth" :disabled="loading">
          {{ loading ? 'Registrando...' : 'Registrarse' }}
        </button>

        <p class="auth-link">
          ¿Ya tienes cuenta? 
          <router-link to="/login">Inicia sesión</router-link>
        </p>
      </form>

    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

export default {
  name: 'Register',
  
  setup() {
    const router = useRouter()
    const authStore = useAuthStore()
    
    const nombre = ref('')
    const email = ref('')
    const password = ref('')
    const error = ref('')
    const loading = ref(false)

    const handleRegister = async () => {
      error.value = ''
      loading.value = true

      const result = await authStore.register(nombre.value, email.value, password.value)
      
      if (result.success) {
        router.push('/login')
      } else {
        error.value = result.error
      }

      loading.value = false
    }

    return { nombre, email, password, error, loading, handleRegister }
  }
}
</script>

<style scoped>
.auth-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f0ff 0%, #ede4ff 50%, #dcc8f8 100%);
  padding: 20px;
}

.auth-container {
  max-width: 400px;
  width: 100%;
  background: white;
  border-radius: 28px;
  padding: 40px;
  box-shadow: 0 20px 60px rgba(124, 58, 237, 0.15);
}

.auth-header {
  text-align: center;
  margin-bottom: 30px;
}

.auth-logo {
  width: 64px;
  height: 64px;
  margin-bottom: 12px;
  border-radius: 14px;
}

.auth-header h1 {
  font-size: 24px;
  font-weight: 700;
  color: #1a1a2e;
}

.auth-header p {
  color: #8b7aaa;
  font-size: 14px;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.form-group label {
  font-size: 14px;
  font-weight: 600;
  color: #4c1d95;
}

.form-group input {
  padding: 12px 16px;
  border: 2px solid #ede4ff;
  border-radius: 12px;
  font-size: 15px;
  transition: border-color 0.3s;
}

.form-group input:focus {
  outline: none;
  border-color: #7c3aed;
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.08);
}

.auth-error {
  background: rgba(239, 68, 68, 0.1);
  color: #ef4444;
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 14px;
}

.btn-auth {
  padding: 14px;
  background: linear-gradient(135deg, #7c3aed, #5b21b6);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: transform 0.2s, box-shadow 0.2s;
}

.btn-auth:hover:not(:disabled) {
  transform: scale(1.02);
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.3);
}

.btn-auth:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.auth-link {
  text-align: center;
  font-size: 14px;
  color: #8b7aaa;
}

.auth-link a {
  color: #7c3aed;
  text-decoration: none;
  font-weight: 600;
}

.auth-link a:hover {
  text-decoration: underline;
}
</style>