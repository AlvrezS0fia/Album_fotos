import axios from 'axios'

// URL del backend
const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'

console.log('🔗 Conectando a:', API_URL)

const api = axios.create({
  baseURL: API_URL,
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  },
  timeout: 10000
})

// Interceptor para añadir el token
api.interceptors.request.use(
  (config) => {
    const token = localStorage.getItem('token')
    if (token) {
      config.headers.Authorization = `Bearer ${token}`
    }
    console.log('📤 Petición a:', config.url)
    return config
  },
  (error) => {
    console.error('❌ Error en petición:', error)
    return Promise.reject(error)
  }
)

// Interceptor para manejar respuestas
api.interceptors.response.use(
  (response) => {
    console.log('📥 Respuesta de:', response.config.url, 'Status:', response.status)
    return response
  },
  (error) => {
    console.error('❌ Error en respuesta:', error)

    if (error.response) {
      console.error('Status:', error.response.status)
      console.error('Data:', error.response.data)
    } else if (error.request) {
      console.error('No se recibió respuesta del servidor. ¿El backend está corriendo en', API_URL, '?')
    }

    return Promise.reject(error)
  }
)

export default api

export const checkServerConnection = async () => {
  try {
    const response = await api.get('/')
    return { connected: true, data: response.data }
  } catch (error) {
    if (error.code === 'ERR_NETWORK' || error.message === 'Network Error') {
      return {
        connected: false,
        error: 'No se pudo conectar con el servidor. Verifica que el backend esté corriendo en ' + API_URL
      }
    }
    return {
      connected: false,
      error: error.response?.data?.error || error.message || 'Error de conexión'
    }
  }
}

export const getApiUrl = () => API_URL
