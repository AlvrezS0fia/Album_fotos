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
          <h1>Comienza tu viaje</h1>
          <p class="info-descripcion">
            Crea tu cuenta gratis y empieza a guardar tus fotos favoritas.
            Organiza tus recuerdos en hermosos cuadernos digitales.
          </p>
          
          <div class="info-beneficios">
            <div class="beneficio">
              <span class="beneficio-icon">📸</span>
              <div>
                <strong>Almacenamiento ilimitado</strong>
                <p>Guarda todas tus fotos sin preocuparte por el espacio</p>
              </div>
            </div>
            <div class="beneficio">
              <span class="beneficio-icon">🎨</span>
              <div>
                <strong>Álbumes personalizados</strong>
                <p>Crea cuadernos con colores y emojis únicos</p>
              </div>
            </div>
            <div class="beneficio">
              <span class="beneficio-icon">🔒</span>
              <div>
                <strong>Privacidad total</strong>
                <p>Tus fotos son solo tuyas, protegidas y seguras</p>
              </div>
            </div>
          </div>

          <div class="info-stats">
            <div class="stat">
              <span class="stat-number">500+</span>
              <span class="stat-label">Usuarios activos</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat">
              <span class="stat-number">1,200+</span>
              <span class="stat-label">Fotos guardadas</span>
            </div>
            <div class="stat-divider"></div>
            <div class="stat">
              <span class="stat-number">98%</span>
              <span class="stat-label">Satisfacción</span>
            </div>
          </div>
        </div>
      </div>

      <!-- ===== COLUMNA DERECHA: FORMULARIO ===== -->
      <div class="auth-form-container">
        <div class="form-header">
          <h2>Crear cuenta</h2>
          <p>Regístrate gratis y comienza a organizar tus fotos</p>
        </div>

        <form @submit.prevent="handleRegister" class="auth-form">
          <div class="form-row">
            <div class="form-group">
              <label for="nombre">
                <svg viewBox="0 0 24 24">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                  <circle cx="12" cy="7" r="4"/>
                </svg>
                Nombre
              </label>
              <input 
                id="nombre"
                v-model="nombre" 
                type="text" 
                placeholder="Tu nombre"
                required
                autocomplete="given-name"
              />
            </div>

            <div class="form-group">
              <label for="apellido">
                <svg viewBox="0 0 24 24">
                  <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                  <circle cx="12" cy="7" r="4"/>
                </svg>
                Apellido
              </label>
              <input 
                id="apellido"
                v-model="apellido" 
                type="text" 
                placeholder="Tu apellido"
                required
                autocomplete="family-name"
              />
            </div>
          </div>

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
                placeholder="Mínimo 6 caracteres"
                required
                autocomplete="new-password"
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
            <div class="password-hint">
              <span :class="{ valido: password.length >= 6 }">✓ Mínimo 6 caracteres</span>
              <span :class="{ valido: /[A-Z]/.test(password) }">✓ Una mayúscula</span>
              <span :class="{ valido: /\d/.test(password) }">✓ Un número</span>
            </div>
          </div>

          <div class="form-group">
            <label for="confirmar">
              <svg viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              Confirmar contraseña
            </label>
            <input 
              id="confirmar"
              v-model="confirmar" 
              :type="showPassword ? 'text' : 'password'" 
              placeholder="••••••••"
              required
              autocomplete="new-password"
            />
          </div>

          <div class="form-group terms-group">
            <label class="terms-label">
              <input type="checkbox" v-model="aceptarTerminos" />
              <span>
                Acepto los 
                <a href="#" @click.prevent="mostrarTerminos = true">Términos y condiciones</a>
                y la 
                <a href="#" @click.prevent="mostrarPrivacidad = true">Política de privacidad</a>
              </span>
            </label>
          </div>

          <div v-if="error" class="form-error">
            <svg viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="10"/>
              <line x1="12" y1="8" x2="12" y2="12"/>
              <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            {{ error }}
          </div>

          <button type="submit" class="btn-submit" :disabled="loading || !aceptarTerminos">
            <span v-if="loading" class="spinner-btn"></span>
            {{ loading ? 'Creando cuenta...' : 'Crear cuenta' }}
          </button>

          <div class="form-footer">
            <p>
              ¿Ya tienes cuenta? 
              <router-link to="/login" class="link-login">Inicia sesión</router-link>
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
            Al registrarte aceptas nuestros 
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
  name: 'Register',

  setup() {
    const router = useRouter()
    const authStore = useAuthStore()

    const nombre = ref('')
    const apellido = ref('')
    const email = ref('')
    const password = ref('')
    const confirmar = ref('')
    const aceptarTerminos = ref(false)
    const showPassword = ref(false)
    const error = ref('')
    const loading = ref(false)

    const handleRegister = async () => {
      error.value = ''

      if (!nombre.value.trim()) {
        error.value = 'El nombre es requerido'
        return
      }

      if (!apellido.value.trim()) {
        error.value = 'El apellido es requerido'
        return
      }

      if (password.value.length < 6) {
        error.value = 'La contraseña debe tener al menos 6 caracteres'
        return
      }

      if (password.value !== confirmar.value) {
        error.value = 'Las contraseñas no coinciden'
        return
      }

      if (!aceptarTerminos.value) {
        error.value = 'Debes aceptar los términos y condiciones'
        return
      }

      loading.value = true

      const nombreCompleto = `${nombre.value} ${apellido.value}`.trim()
      const result = await authStore.register(nombreCompleto, email.value, password.value)

      if (result.success) {
        router.push('/login')
      } else {
        error.value = result.error || 'Error al registrar usuario'
      }

      loading.value = false
    }

    return {
      nombre,
      apellido,
      email,
      password,
      confirmar,
      aceptarTerminos,
      showPassword,
      error,
      loading,
      handleRegister
    }
  }
}
</script>

<style scoped>
/* ===== MISMOS ESTILOS QUE LOGIN ===== */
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

.info-beneficios {
  display: flex;
  flex-direction: column;
  gap: 16px;
  margin-bottom: 28px;
}

.beneficio {
  display: flex;
  gap: 14px;
  align-items: flex-start;
}

.beneficio-icon {
  font-size: 28px;
  flex-shrink: 0;
  width: 44px;
  text-align: center;
}

.beneficio strong {
  display: block;
  font-size: 15px;
  margin-bottom: 2px;
}

.beneficio p {
  font-size: 13px;
  opacity: 0.7;
  line-height: 1.5;
  margin: 0;
}

.info-stats {
  display: flex;
  align-items: center;
  justify-content: space-around;
  padding: 16px 20px;
  background: rgba(255, 255, 255, 0.08);
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(10px);
}

.stat {
  text-align: center;
}
.stat-number {
  display: block;
  font-size: 24px;
  font-weight: 800;
}
.stat-label {
  font-size: 12px;
  opacity: 0.6;
}
.stat-divider {
  width: 1px;
  height: 30px;
  background: rgba(255, 255, 255, 0.15);
}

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

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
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

.password-hint {
  display: flex;
  gap: 12px;
  font-size: 11px;
  color: var(--text-muted);
  flex-wrap: wrap;
  margin-top: 4px;
}
.password-hint span {
  display: flex;
  align-items: center;
  gap: 4px;
  transition: var(--transition);
}
.password-hint span.valido {
  color: var(--success);
}

.terms-group {
  margin-top: 4px;
}
.terms-label {
  display: flex !important;
  align-items: center !important;
  gap: 10px !important;
  font-size: 13px !important;
  font-weight: 500 !important;
  color: var(--text-secondary) !important;
  cursor: pointer;
}
.terms-label input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: var(--violet-600);
  cursor: pointer;
  flex-shrink: 0;
}
.terms-label a {
  color: var(--violet-600);
  text-decoration: none;
  font-weight: 600;
}
.terms-label a:hover {
  text-decoration: underline;
}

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

.form-footer {
  text-align: center;
  font-size: 15px;
  color: var(--text-muted);
  margin-top: 4px;
}

.link-login {
  color: var(--violet-600);
  text-decoration: none;
  font-weight: 700;
  transition: var(--transition);
}
.link-login:hover {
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
  .info-beneficios {
    display: none;
  }
  .info-stats {
    padding: 12px 16px;
  }
  .stat-number {
    font-size: 20px;
  }
  
  .auth-form-container {
    padding: 32px 28px;
    max-width: 100%;
    min-height: auto;
  }
  .form-header h2 {
    font-size: 24px;
  }
  .form-row {
    grid-template-columns: 1fr;
    gap: 16px;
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
  .info-descripcion {
    font-size: 14px;
    margin-bottom: 20px;
  }
  .info-stats {
    flex-wrap: wrap;
    gap: 8px;
  }
  .stat-divider {
    display: none;
  }
  
  .auth-form-container {
    padding: 24px 20px;
  }
  .form-header h2 {
    font-size: 22px;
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
  .password-hint {
    flex-direction: column;
    gap: 4px;
  }
}
</style>