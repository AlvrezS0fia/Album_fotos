import { defineStore } from 'pinia'
import api from '../services/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null,
    token: localStorage.getItem('token') || null,
    loading: false
  }),

  getters: {
    isAuthenticated: (state) => !!state.token && !!state.user
  },

  actions: {
    async login(email, password) {
      this.loading = true
      this.error = null
      
      try {
        const response = await api.post('/auth/login', { email, password })
        
        if (response.data && response.data.success) {
          this.token = response.data.token
          this.user = response.data.user
          localStorage.setItem('token', response.data.token)
          return { success: true }
        } else {
          return { 
            success: false, 
            error: response.data?.message || 'Error al iniciar sesión' 
          }
        }
      } catch (error) {
        console.error('Error en login:', error)
        let errorMessage = 'Error de conexión con el servidor'

        if (error.code === 'ERR_NETWORK' || error.message === 'Network Error') {
          errorMessage = 'No se pudo conectar con el servidor. Verifica que el backend esté corriendo.'
        } else if (error.response?.data?.error) {
          errorMessage = error.response.data.error
        } else if (error.response?.data?.message) {
          errorMessage = error.response.data.message
        } else if (error.response?.status === 0) {
          errorMessage = 'Error de red. ¿El backend está corriendo?'
        }

        return {
          success: false,
          error: errorMessage
        }
      } finally {
        this.loading = false
      }
    },

    async register(nombre, email, password) {
      this.loading = true
      try {
        const response = await api.post('/auth/register', { nombre, email, password })

        if (response.data && response.data.success) {
          return { success: true, message: response.data.message }
        } else {
          return {
            success: false,
            error: response.data?.message || response.data?.error || 'Error al registrar'
          }
        }
      } catch (error) {
        console.error('Error en register:', error)
        let errorMessage = 'Error de conexión con el servidor'

        if (error.code === 'ERR_NETWORK' || error.message === 'Network Error') {
          errorMessage = 'No se pudo conectar con el servidor. Verifica que el backend esté corriendo.'
        } else if (error.response?.data?.error) {
          errorMessage = error.response.data.error
        } else if (error.response?.data?.message) {
          errorMessage = error.response.data.message
        } else if (error.response?.status === 0) {
          errorMessage = 'Error de red. ¿El backend está corriendo?'
        }

        return {
          success: false,
          error: errorMessage
        }
      } finally {
        this.loading = false
      }
    },

    async verify() {
      try {
        const response = await api.get('/auth/verify')
        if (response.data && response.data.success) {
          this.user = response.data.user
          return true
        }
        return false
      } catch (error) {
        console.error('Error en verify:', error)
        return false
      }
    },

    logout() {
      this.token = null
      this.user = null
      localStorage.removeItem('token')
      window.location.href = '/login'
    }
  }
})