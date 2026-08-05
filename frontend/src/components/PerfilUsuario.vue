<template>
  <div class="perfil-container">
    
    <header class="perfil-header">
      <button class="btn-volver" @click="$router.push('/')">
        <svg class="icon" viewBox="0 0 24 24">
          <polyline points="15 18 9 12 15 6"/>
        </svg>
        Volver
      </button>
      <h1>Mi Perfil</h1>
      <button class="btn-logout" @click="handleLogout" title="Cerrar sesión">
        <svg class="icon" viewBox="0 0 24 24">
          <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
          <polyline points="16 17 21 12 16 7"/>
          <line x1="21" y1="12" x2="9" y2="12"/>
        </svg>
        Cerrar sesión
      </button>
    </header>

    <div class="perfil-card">
      <div class="avatar-container">
        <div class="avatar">
          <span>{{ user?.nombre?.charAt(0) || '?' }}</span>
        </div>
      </div>

      <form @submit.prevent="guardarPerfil" class="perfil-form">
        <div class="form-group">
          <label>Nombre</label>
          <input v-model="form.nombre" type="text" placeholder="Tu nombre" required />
        </div>

        <div class="form-group">
          <label>Email</label>
          <input v-model="form.email" type="email" placeholder="tu@email.com" required />
        </div>

        <div v-if="error" class="form-error">{{ error }}</div>
        <div v-if="success" class="form-success">{{ success }}</div>

        <button type="submit" class="btn-guardar" :disabled="loading">
          {{ loading ? 'Guardando...' : 'Guardar cambios' }}
        </button>
      </form>
    </div>

    <div class="perfil-card password-card">
      <h3>Cambiar contraseña</h3>
      
      <form @submit.prevent="cambiarPassword" class="perfil-form">
        <div class="form-group">
          <label>Contraseña actual</label>
          <input v-model="passwordForm.actual" type="password" placeholder="••••••••" required />
        </div>

        <div class="form-group">
          <label>Nueva contraseña</label>
          <input v-model="passwordForm.nueva" type="password" placeholder="Mínimo 6 caracteres" required />
        </div>

        <div class="form-group">
          <label>Confirmar contraseña</label>
          <input v-model="passwordForm.confirmar" type="password" placeholder="••••••••" required />
        </div>

        <div v-if="passwordError" class="form-error">{{ passwordError }}</div>
        <div v-if="passwordSuccess" class="form-success">{{ passwordSuccess }}</div>

        <button type="submit" class="btn-password" :disabled="passwordLoading">
          {{ passwordLoading ? 'Cambiando...' : 'Cambiar contraseña' }}
        </button>
      </form>
    </div>

    <footer class="footer">
      <p>
        <svg class="icon" viewBox="0 0 24 24">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
        </svg>
        {{ new Date().getFullYear() }} Mi Cuaderno · Mi Perfil
      </p>
    </footer>

  </div>
</template>

<script>
import { ref, reactive, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

export default {
  name: 'PerfilUsuario',
  
  setup() {
    const router = useRouter()
    const authStore = useAuthStore()
    
    const user = ref(authStore.user)
    const form = reactive({
      nombre: user.value?.nombre || '',
      email: user.value?.email || ''
    })
    
    const passwordForm = reactive({
      actual: '',
      nueva: '',
      confirmar: ''
    })
    
    const loading = ref(false)
    const error = ref('')
    const success = ref('')
    
    const passwordLoading = ref(false)
    const passwordError = ref('')
    const passwordSuccess = ref('')

    const guardarPerfil = async () => {
      error.value = ''
      success.value = ''
      loading.value = true

      const result = await authStore.updateProfile(form.nombre, form.email)
      
      if (result.success) {
        success.value = result.message
        user.value = authStore.user
      } else {
        error.value = result.error
      }

      loading.value = false
    }

    const cambiarPassword = async () => {
      passwordError.value = ''
      passwordSuccess.value = ''
      
      if (passwordForm.nueva !== passwordForm.confirmar) {
        passwordError.value = 'Las contraseñas no coinciden'
        return
      }
      
      if (passwordForm.nueva.length < 6) {
        passwordError.value = 'La nueva contraseña debe tener al menos 6 caracteres'
        return
      }

      passwordLoading.value = true

      const result = await authStore.changePassword(
        passwordForm.actual,
        passwordForm.nueva
      )
      
      if (result.success) {
        passwordSuccess.value = result.message
        passwordForm.actual = ''
        passwordForm.nueva = ''
        passwordForm.confirmar = ''
      } else {
        passwordError.value = result.error
      }

      passwordLoading.value = false
    }

    const handleLogout = () => {
      authStore.logout()
    }

    onMounted(() => {
      if (!authStore.isAuthenticated) {
        router.push('/login')
      }
    })

    return {
      user,
      form,
      passwordForm,
      loading,
      error,
      success,
      passwordLoading,
      passwordError,
      passwordSuccess,
      guardarPerfil,
      cambiarPassword,
      handleLogout
    }
  }
}
</script>

<style scoped>
.perfil-container {
  max-width: 900px;
  width: 100%;
  margin: 0 auto;
  padding: 28px 32px;
  background: var(--bg-card);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-lg);
  border: 1px solid rgba(124, 58, 237, 0.06);
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  transition: var(--transition);
}

@media (max-width: 768px) {
  .perfil-container {
    padding: 16px 18px;
    border-radius: 0;
    margin: 0;
    min-height: 100vh;
  }
}

.perfil-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 20px;
  border-bottom: 2px solid var(--border-color);
  margin-bottom: 24px;
}

.btn-volver {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 8px 16px;
  background: var(--violet-100);
  border: none;
  border-radius: var(--radius);
  font-size: 13px;
  font-weight: 600;
  color: var(--text-secondary);
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
}

.btn-volver:hover {
  background: var(--violet-200);
  transform: scale(1.02);
}

.perfil-header h1 {
  font-size: 24px;
  font-weight: 700;
  color: var(--text-primary);
}

.btn-logout {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  background: rgba(239, 68, 68, 0.1);
  border: none;
  border-radius: var(--radius);
  font-size: 13px;
  font-weight: 600;
  color: var(--danger);
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
}

.btn-logout:hover {
  background: rgba(239, 68, 68, 0.2);
  transform: scale(1.02);
}

.perfil-card {
  background: var(--bg-input);
  border-radius: var(--radius-lg);
  padding: 28px 32px;
  margin-bottom: 20px;
  border: 1px solid var(--border-color);
}

.password-card h3 {
  font-size: 18px;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 16px;
}

.avatar-container {
  display: flex;
  justify-content: center;
  margin-bottom: 24px;
}

.avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
  font-weight: 700;
  color: white;
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.2);
}

.perfil-form {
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
  color: var(--text-secondary);
}

.form-group input {
  padding: 12px 16px;
  border: 2px solid var(--border-color);
  border-radius: var(--radius);
  background: var(--bg-card);
  color: var(--text-primary);
  font-size: 15px;
  font-family: 'Quicksand', sans-serif;
  transition: var(--transition);
}

.form-group input:focus {
  outline: none;
  border-color: var(--violet-400);
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.08);
}

.form-error {
  background: rgba(239, 68, 68, 0.1);
  color: var(--danger);
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 14px;
}

.form-success {
  background: rgba(34, 197, 94, 0.1);
  color: var(--success);
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 14px;
}

.btn-guardar {
  padding: 14px;
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  border: none;
  border-radius: var(--radius);
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
}

.btn-guardar:hover:not(:disabled) {
  transform: scale(1.02);
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.3);
}

.btn-guardar:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.btn-password {
  padding: 14px;
  background: var(--bg-card);
  color: var(--text-primary);
  border: 2px solid var(--border-color);
  border-radius: var(--radius);
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
}

.btn-password:hover:not(:disabled) {
  background: var(--violet-100);
  transform: scale(1.02);
}

.btn-password:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.footer {
  margin-top: 24px;
  padding-top: 16px;
  border-top: 2px solid var(--border-color);
  text-align: center;
}

.footer p {
  font-size: 13px;
  color: var(--text-muted);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
}

.footer .icon {
  width: 16px;
  height: 16px;
  color: var(--violet-400);
}

@media (max-width: 600px) {
  .perfil-container {
    padding: 12px 14px;
  }
  
  .perfil-header {
    flex-wrap: wrap;
  }
  
  .perfil-header h1 {
    order: 3;
    width: 100%;
    text-align: center;
    font-size: 20px;
  }
  
  .btn-volver {
    order: 1;
  }
  
  .btn-logout {
    order: 2;
  }
  
  .perfil-card {
    padding: 20px;
  }
}
</style>