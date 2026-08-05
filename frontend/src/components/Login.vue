<template>
  <div class="auth-page">
    <!-- ===== FONDO DECORATIVO ===== -->
    <div class="auth-bg">
      <div class="bg-blob blob-1"></div>
      <div class="bg-blob blob-2"></div>
      <div class="bg-blob blob-3"></div>
      <div class="bg-blob blob-4"></div>
    </div>

    <div class="auth-container">
      <!-- ===== COLUMNA IZQUIERDA: INFORMACIÓN ===== -->
      <div class="auth-info">
        <div class="info-content">
          <div class="info-logo">
            <img src="/logo.png" alt="Mi Cuaderno" />
          </div>
          <h1>Mi Cuaderno</h1>
          <p class="info-descripcion">
            Organiza tus recuerdos, guarda tus fotos y crea álbumes 
            personalizados en un solo lugar. Tu memoria visual, siempre contigo.
          </p>
          
          <div class="info-caracteristicas">
            <div class="caracteristica">
              <svg viewBox="0 0 24 24">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                <polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
              <span>Guarda tus fotos favoritas</span>
            </div>
            <div class="caracteristica">
              <svg viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
              <span>Crea álbumes personalizados</span>
            </div>
            <div class="caracteristica">
              <svg viewBox="0 0 24 24">
                <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                <path d="M2 17l10 5 10-5"/>
                <path d="M2 12l10 5 10-5"/>
              </svg>
              <span>Accede desde cualquier lugar</span>
            </div>
          </div>

          <div class="info-testimonio">
            <div class="testimonio-avatar">🌟</div>
            <blockquote>
              "La mejor manera de guardar mis recuerdos. Simple, bonito y fácil de usar."
            </blockquote>
            <cite>— Usuario satisfecho</cite>
          </div>
        </div>
      </div>

      <!-- ===== COLUMNA DERECHA: FORMULARIO ===== -->
      <div class="auth-form-container">
        <div class="form-header">
          <h2>Bienvenido de vuelta</h2>
          <p>Inicia sesión para ver tus fotos y álbumes</p>
        </div>

        <form @submit.prevent="handleLogin" class="auth-form">
          <div class="form-group">
            <label for="email">
              <svg viewBox="0 0 24 24">
                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                <polyline points="22 6 12 13 2 6"/>
              </svg>
              Correo electrónico
            </label>
            <input 
              id="email"
              v-model="email" 
              type="email" 
              placeholder="tu@email.com"
              required
              autocomplete="email"
            />
          </div>

          <div class="form-group">
            <label for="password">
              <svg viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              Contraseña
            </label>
            <div class="password-wrapper">
              <input 
                id="password"
                v-model="password" 
                :type="showPassword ? 'text' : 'password'" 
                placeholder="••••••••"
                required
                autocomplete="current-password"
              />
              <button 
                type="button" 
                class="toggle-password"
                @click="showPassword = !showPassword"
              >
                <svg v-if="showPassword" viewBox="0 0 24 24">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                  <circle cx="12" cy="12" r="3"/>
                </svg>
                <svg v-else viewBox="0 0 24 24">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                  <line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
              </button>
            </div>
          </div>

          <div class="form-options">
            <label class="remember-me">
              <input type="checkbox" v-model="remember" />
              <span>Recordarme</span>
            </label>
            <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>
          </div>

          <div v-if="error" class="form-error">
            <svg viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10"/>
              <line x1="12" y1="8" x2="12" y2="12"/>
              <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ error }}
          </div>

          <button type="submit" class="btn-submit" :disabled="loading">
            <span v-if="loading" class="spinner-btn"></span>
            {{ loading ? 'Iniciando sesión...' : 'Iniciar Sesión' }}
          </button>

          <div class="form-footer">
            <p>
              ¿No tienes cuenta? 
              <router-link to="/register" class="link-register">Regístrate</router-link>
            </p>
          </div>
        </form>

        <div class="form-footer-info">
          <p>
            <svg viewBox="0 0 24 24">
              <path d="M12 2L2 7l10 5 10-5-10-5z"/>
              <path d="M2 17l10 5 10-5"/>
              <path d="M2 12l10 5 10-5"/>
            </svg>
            Al iniciar sesión aceptas nuestros 
            <a href="#">Términos y condiciones</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

export default {
  name: 'Login',

  setup() {
    const router = useRouter()
    const authStore = useAuthStore()

    const email = ref('demo@email.com')
    const password = ref('password')
    const remember = ref(false)
    const showPassword = ref(false)
    const error = ref('')
    const loading = ref(false)

    const handleLogin = async () => {
      error.value = ''
      loading.value = true

      const result = await authStore.login(email.value, password.value)

      if (result.success) {
        router.push('/')
      } else {
        error.value = result.error || 'Credenciales incorrectas. Verifica tus datos.'
      }

      loading.value = false
    }

    return {
      email,
      password,
      remember,
      showPassword,
      error,
      loading,
      handleLogin
    }
  }
}
</script>

<style scoped>
/* ========================================== */
/* ===== PÁGINA COMPLETA ===== */
/* ========================================== */

.auth-page {
  min-height: 100vh;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f0ff 0%, #ede4ff 40%, #dcc8f8 100%);
  padding: 20px;
  position: relative;
  overflow: hidden;
}

/* ========================================== */
/* ===== FONDO DECORATIVO ===== */
/* ========================================== */

.auth-bg {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
  overflow: hidden;
  z-index: 0;
}

.bg-blob {
  position: absolute;
  border-radius: 50%;
  opacity: 0.08;
}

.blob-1 {
  width: 500px;
  height: 500px;
  background: var(--violet-600);
  top: -150px;
  right: -150px;
  animation: floatBlob 10s ease-in-out infinite;
}

.blob-2 {
  width: 400px;
  height: 400px;
  background: var(--violet-400);
  bottom: -100px;
  left: -100px;
  animation: floatBlob 12s ease-in-out infinite reverse;
}

.blob-3 {
  width: 300px;
  height: 300px;
  background: var(--violet-300);
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  animation: floatBlob 8s ease-in-out infinite;
}

.blob-4 {
  width: 200px;
  height: 200px;
  background: var(--violet-500);
  top: 20%;
  right: 20%;
  animation: floatBlob 14s ease-in-out infinite;
}

@keyframes floatBlob {
  0%, 100% { transform: translate(0, 0) scale(1); }
  33% { transform: translate(40px, -40px) scale(1.1); }
  66% { transform: translate(-30px, 30px) scale(0.9); }
}

/* ========================================== */
/* ===== CONTENEDOR PRINCIPAL ===== */
/* ========================================== */

.auth-container {
  display: flex;
  max-width: 1200px;
  width: 100%;
  min-height: 600px;
  max-height: 90vh;
  background: var(--bg-card);
  border-radius: 32px;
  box-shadow: 0 30px 80px rgba(0, 0, 0, 0.12);
  overflow: hidden;
  position: relative;
  z-index: 1;
  border: 1px solid rgba(255, 255, 255, 0.2);
  backdrop-filter: blur(10px);
}

/* ========================================== */
/* ===== COLUMNA IZQUIERDA - INFORMACIÓN ===== */
/* ========================================== */

.auth-info {
  flex: 1.2;
  padding: 56px 48px;
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  display: flex;
  align-items: center;
  min-height: 500px;
  position: relative;
  overflow: hidden;
}

.auth-info::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -50%;
  width: 200%;
  height: 200%;
  background: radial-gradient(circle at 70% 30%, rgba(255,255,255,0.05), transparent 70%);
  pointer-events: none;
}

.info-content {
  max-width: 420px;
  position: relative;
  z-index: 1;
}

.info-logo {
  width: 72px;
  height: 72px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 24px;
  backdrop-filter: blur(10px);
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.info-logo img {
  width: 44px;
  height: 44px;
  object-fit: contain;
  filter: brightness(0) invert(1);
}

.auth-info h1 {
  font-size: 36px;
  font-weight: 800;
  margin-bottom: 12px;
  letter-spacing: -0.5px;
}

.info-descripcion {
  font-size: 16px;
  line-height: 1.8;
  opacity: 0.85;
  margin-bottom: 28px;
}

.info-caracteristicas {
  display: flex;
  flex-direction: column;
  gap: 14px;
  margin-bottom: 32px;
}

.caracteristica {
  display: flex;
  align-items: center;
  gap: 14px;
  font-size: 15px;
  opacity: 0.9;
}

.caracteristica svg {
  width: 22px;
  height: 22px;
  stroke: white;
  stroke-width: 2;
  fill: none;
  flex-shrink: 0;
}

.info-testimonio {
  padding: 20px 24px;
  background: rgba(255, 255, 255, 0.08);
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(10px);
}

.testimonio-avatar {
  font-size: 32px;
  margin-bottom: 8px;
}

.info-testimonio blockquote {
  font-size: 15px;
  line-height: 1.6;
  opacity: 0.9;
  font-style: italic;
  margin-bottom: 6px;
}

.info-testimonio cite {
  font-size: 13px;
  opacity: 0.6;
  font-style: normal;
}

/* ========================================== */
/* ===== COLUMNA DERECHA - FORMULARIO ===== */
/* ========================================== */

.auth-form-container {
  flex: 1;
  padding: 48px 44px;
  max-width: 460px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  min-height: 500px;
}

.form-header {
  margin-bottom: 28px;
}

.form-header h2 {
  font-size: 30px;
  font-weight: 800;
  color: var(--text-primary);
  margin-bottom: 6px;
}

.form-header p {
  color: var(--text-muted);
  font-size: 16px;
}

/* ===== FORMULARIO ===== */
.auth-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-group label {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  font-weight: 600;
  color: var(--text-secondary);
}

.form-group label svg {
  width: 18px;
  height: 18px;
  stroke: var(--violet-600);
  stroke-width: 2;
  fill: none;
}

.form-group input {
  padding: 14px 18px;
  border: 2px solid var(--border-color);
  border-radius: 14px;
  font-size: 16px;
  background: var(--bg-input);
  color: var(--text-primary);
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
  width: 100%;
}

.form-group input:focus {
  outline: none;
  border-color: var(--violet-600);
  box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.08);
}

.form-group input::placeholder {
  color: var(--text-muted);
}

.password-wrapper {
  position: relative;
}

.password-wrapper input {
  padding-right: 52px;
}

.toggle-password {
  position: absolute;
  right: 14px;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  cursor: pointer;
  color: var(--text-muted);
  padding: 4px;
  transition: var(--transition);
}

.toggle-password:hover {
  color: var(--text-primary);
}

.toggle-password svg {
  width: 22px;
  height: 22px;
  stroke: currentColor;
  stroke-width: 2;
  fill: none;
}

/* ===== OPCIONES ===== */
.form-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 14px;
}

.remember-me {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  color: var(--text-secondary);
}

.remember-me input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: var(--violet-600);
  cursor: pointer;
}

.forgot-password {
  color: var(--violet-600);
  text-decoration: none;
  font-weight: 500;
  transition: var(--transition);
}

.forgot-password:hover {
  text-decoration: underline;
  color: var(--violet-700);
}

/* ===== ERROR ===== */
.form-error {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 18px;
  background: rgba(239, 68, 68, 0.08);
  border: 1px solid rgba(239, 68, 68, 0.15);
  border-radius: 12px;
  color: var(--danger);
  font-size: 14px;
}

.form-error svg {
  width: 20px;
  height: 20px;
  stroke: currentColor;
  stroke-width: 2;
  fill: none;
  flex-shrink: 0;
}

/* ===== BOTÓN SUBMIT ===== */
.btn-submit {
  padding: 18px;
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  border: none;
  border-radius: 14px;
  font-size: 17px;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  min-height: 58px;
}

.btn-submit:hover:not(:disabled) {
  transform: scale(1.02);
  box-shadow: 0 8px 30px rgba(124, 58, 237, 0.3);
}

.btn-submit:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

.spinner-btn {
  width: 24px;
  height: 24px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-top-color: white;
  border-radius: 50%;
  animation: spin 0.7s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* ===== FOOTER ===== */
.form-footer {
  text-align: center;
  font-size: 15px;
  color: var(--text-muted);
  margin-top: 4px;
}

.link-register {
  color: var(--violet-600);
  text-decoration: none;
  font-weight: 700;
  transition: var(--transition);
}

.link-register:hover {
  text-decoration: underline;
  color: var(--violet-700);
}

.form-footer-info {
  margin-top: 20px;
  padding-top: 16px;
  border-top: 1px solid var(--border-color);
  text-align: center;
  font-size: 13px;
  color: var(--text-muted);
}

.form-footer-info p {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  flex-wrap: wrap;
}

.form-footer-info svg {
  width: 16px;
  height: 16px;
  stroke: currentColor;
  stroke-width: 2;
  fill: none;
}

.form-footer-info a {
  color: var(--violet-600);
  text-decoration: none;
  font-weight: 500;
}

.form-footer-info a:hover {
  text-decoration: underline;
}

/* ========================================== */
/* ===== RESPONSIVE ===== */
/* ========================================== */

@media (max-width: 1024px) {
  .auth-container {
    max-width: 900px;
    min-height: auto;
    max-height: none;
  }
  
  .auth-info {
    padding: 40px 32px;
  }
  
  .auth-info h1 {
    font-size: 30px;
  }
}

@media (max-width: 900px) {
  .auth-container {
    flex-direction: column;
    max-width: 500px;
    max-height: none;
  }
  
  .auth-info {
    padding: 32px 28px;
    min-height: auto;
  }
  
  .auth-info h1 {
    font-size: 26px;
  }
  
  .info-caracteristicas {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }
  
  .info-testimonio {
    display: none;
  }
  
  .auth-form-container {
    padding: 32px 28px;
    max-width: 100%;
    min-height: auto;
  }
  
  .form-header h2 {
    font-size: 24px;
  }
}

@media (max-width: 500px) {
  .auth-page {
    padding: 10px;
  }
  
  .auth-container {
    border-radius: 20px;
    max-width: 100%;
  }
  
  .auth-info {
    padding: 24px 20px;
  }
  
  .auth-info h1 {
    font-size: 22px;
  }
  
  .info-caracteristicas {
    grid-template-columns: 1fr;
    gap: 8px;
  }
  
  .info-descripcion {
    font-size: 14px;
    margin-bottom: 20px;
  }
  
  .auth-form-container {
    padding: 24px 20px;
  }
  
  .form-header h2 {
    font-size: 22px;
  }
  
  .form-options {
    flex-direction: column;
    gap: 8px;
    align-items: flex-start;
  }
  
  .form-group input {
    padding: 12px 14px;
    font-size: 15px;
  }
  
  .btn-submit {
    padding: 14px;
    font-size: 16px;
    min-height: 50px;
  }
  
  .form-error {
    font-size: 13px;
    padding: 12px 14px;
  }
}
</style>