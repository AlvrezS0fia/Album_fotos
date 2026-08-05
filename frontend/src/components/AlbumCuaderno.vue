<template>
  <div class="album-container">
    
    <!-- ===== HEADER CON PERFIL Y LOGOUT ===== -->
    <header class="header-cuaderno">
      <div class="header-left">
        <div class="logo-container">
          <img 
            src="/logo.png" 
            alt="Mi Cuaderno" 
            class="logo-img"
            @error="handleLogoError"
          />
        </div>
        <div>
          <h1>Mi Cuaderno</h1>
          <span class="header-sub">{{ albumes.length }} cuadernos</span>
        </div>
      </div>
      <div class="header-actions">
        <button class="btn-perfil" @click="$router.push('/perfil')" title="Mi perfil">
          <svg class="icon" viewBox="0 0 24 24">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
          </svg>
        </button>
        <button class="btn-tema" @click="$emit('alternar-tema')" title="Cambiar tema">
          <svg class="icon" viewBox="0 0 24 24">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
          </svg>
        </button>
        <button class="btn-logout" @click="handleLogout" title="Cerrar sesión">
          <svg class="icon" viewBox="0 0 24 24">
            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>
          </svg>
        </button>
      </div>
    </header>

    <!-- ===== VISTA: LISTA DE CUADERNOS ===== -->
    <div v-if="!albumActivo" class="vista-cuadernos">
      
      <div class="crear-cuaderno">
        <button class="btn btn-primary" @click="abrirModalCrear">
          <svg class="icon" viewBox="0 0 24 24">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
          </svg>
          Nuevo cuaderno
        </button>
      </div>

      <div class="grid-cuadernos" v-if="!cargando">
        <div 
          v-for="album in albumes" 
          :key="album.id"
          class="album-card fade-in"
          :style="{ borderColor: album.color }"
          @click="abrirAlbum(album.id)"
        >
          <div class="album-portada" :style="{ 
            background: `linear-gradient(135deg, ${album.color}, ${ajustarColor(album.color)})` 
          }">
            <img 
              v-if="album.fotos && album.fotos.length > 0" 
              :src="album.fotos[0].url" 
              :alt="album.nombre"
              class="portada-imagen"
            />
            <span class="album-emoji-esquina">{{ album.emoji }}</span>
            <span class="album-badge">{{ album.fotos ? album.fotos.length : 0 }}</span>
          </div>
          
          <div class="album-info">
            <h3>{{ album.nombre }}</h3>
          </div>
          
          <div class="album-acciones">
            <button class="btn-editar-album" @click.stop="abrirModalEditar(album.id)" title="Editar">
              <svg class="icon" viewBox="0 0 24 24">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
              </svg>
            </button>
            <button class="btn-eliminar-album" @click.stop="confirmarEliminarAlbum(album.id)" title="Eliminar">
              <svg class="icon" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
              </svg>
            </button>
          </div>
        </div>

        <div v-if="albumes.length === 0" class="mensaje-vacio">
          <div class="vacio-icono">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
              <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
              <line x1="8" y1="7" x2="16" y2="7"/>
              <line x1="8" y1="11" x2="16" y2="11"/>
              <line x1="8" y1="15" x2="12" y2="15"/>
            </svg>
          </div>
          <h3>¡Bienvenido a Mi Cuaderno!</h3>
          <p>Organiza tus recuerdos creando tu primer cuaderno</p>
          <button class="btn-primero" @click="abrirModalCrear">
            <svg class="icon" viewBox="0 0 24 24">
              <line x1="12" y1="5" x2="12" y2="19"/>
              <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Crear mi primer cuaderno
          </button>
        </div>
      </div>

      <div v-if="cargando" class="cargando">
        <div class="spinner"></div>
        <p>Cargando tus cuadernos...</p>
      </div>
    </div>

    <!-- ===== VISTA: CUADERNO ABIERTO ===== -->
    <div v-else class="vista-album">
      
      <div class="album-header">
        <button class="btn-volver" @click="cerrarAlbum">
          <svg class="icon" viewBox="0 0 24 24">
            <polyline points="15 18 9 12 15 6"/>
          </svg>
          Volver
        </button>
        <h2 @dblclick="abrirModalEditar(albumActual.id)" title="Doble clic para editar nombre">
          {{ albumActual.nombre }}
          <span class="editar-hint">✏️</span>
        </h2>
        <div class="header-acciones">
          <button class="btn-editar-header" @click="abrirModalEditar(albumActual.id)" title="Editar nombre">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
              <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
          </button>
          <button class="btn-subir" @click="abrirSelector" title="Subir fotos">
            <svg class="icon" viewBox="0 0 24 24">
              <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
              <polyline points="17 8 12 3 7 8"/>
              <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            Subir
          </button>
        </div>
      </div>

      <div class="controles-album">
        <div class="buscador">
          <svg class="icon" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <input 
            v-model="busqueda" 
            placeholder="Buscar fotos..."
            class="input-buscar"
          />
        </div>
        
        <div class="filtros">
          <button 
            v-for="filtro in opcionesFiltro" 
            :key="filtro.valor"
            class="filtro-btn"
            :class="{ activo: filtroActivo === filtro.valor }"
            @click="filtroActivo = filtro.valor"
          >
            {{ filtro.etiqueta }}
            <span class="badge">{{ obtenerConteo(filtro.valor) }}</span>
          </button>
        </div>
      </div>

      <input 
        type="file" 
        accept="image/*" 
        multiple
        ref="inputArchivo"
        @change="subirFotos"
        class="input-oculto"
      />

      <div class="galeria" v-if="!cargandoFotos">
        <div 
          v-for="(foto, index) in fotosFiltradas" 
          :key="foto.id"
          class="foto-item fade-in"
          :style="{ animationDelay: (index * 0.02) + 's' }"
          @click="abrirModal(index)"
        >
          <img :src="foto.url" :alt="foto.nombre" loading="lazy" />
          <div class="foto-overlay">
            <span class="foto-nombre">{{ foto.nombre }}</span>
            <span class="foto-fecha">
              <svg class="icon" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/>
                <line x1="8" y1="2" x2="8" y2="6"/>
                <line x1="3" y1="10" x2="21" y2="10"/>
              </svg>
              {{ formatearFecha(foto.fecha) }}
            </span>
            <button class="btn-favorito" @click.stop="toggleFavorito(index)">
              <svg class="icon" viewBox="0 0 24 24" :fill="foto.favorita ? 'currentColor' : 'none'">
                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
              </svg>
            </button>
            <button class="btn-eliminar-foto" @click.stop="confirmarEliminarFoto(index)">
              <svg class="icon" viewBox="0 0 24 24">
                <polyline points="3 6 5 6 21 6"/>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
              </svg>
            </button>
          </div>
        </div>

        <div v-if="albumActual && albumActual.fotos && albumActual.fotos.length === 0" class="mensaje-vacio-fotos">
          <svg class="icon icon-xl" viewBox="0 0 24 24">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="17 8 12 3 7 8"/>
            <line x1="12" y1="3" x2="12" y2="15"/>
          </svg>
          <h3>Este cuaderno está vacío</h3>
          <p>Haz clic en "Subir" para agregar tus fotos</p>
        </div>

        <div v-if="fotosFiltradas.length === 0 && albumActual && albumActual.fotos && albumActual.fotos.length > 0" class="mensaje-vacio">
          <svg class="icon icon-xl" viewBox="0 0 24 24">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
          </svg>
          <h3>No se encontraron fotos</h3>
          <p>Intenta con otra búsqueda</p>
        </div>
      </div>

      <div v-if="cargandoFotos" class="cargando">
        <div class="spinner"></div>
        <p>Cargando fotos...</p>
      </div>

      <div class="contador-fotos" v-if="albumActual">
        <span>{{ albumActual.fotos ? albumActual.fotos.length : 0 }} fotos</span>
      </div>

    </div>

    <!-- ===== MODALES ===== -->
    <ModalCrearAlbum
      :visible="mostrarModalCrear"
      :emojis-disponibles="emojis"
      :colores-disponibles="colores"
      @crear="crearAlbum"
      @cancelar="cerrarModalCrear"
    />

    <ModalEditarAlbum
      :visible="mostrarModalEditar"
      :nombre-actual="albumEditando?.nombre || ''"
      :color-actual="albumEditando?.color || '#ede4ff'"
      :emoji-actual="albumEditando?.emoji || '📓'"
      :emojis-disponibles="emojis"
      :colores-disponibles="colores"
      @guardar="guardarEdicionAlbum"
      @cancelar="cerrarModalEditar"
    />

    <ModalSubirFoto
      :visible="mostrarModalSubir"
      :archivo="archivoSeleccionado"
      @subir="subirFotoConNombre"
      @cancelar="cerrarModalSubir"
    />

    <div v-if="errorSubida" class="subida-error">
      {{ errorSubida }}
    </div>

    <ModalConfirmacion
      :visible="mostrarModalEliminarAlbum"
      titulo="¿Eliminar cuaderno?"
      mensaje="Esto eliminará el cuaderno y todas sus fotos."
      textoConfirmar="Eliminar"
      textoCancelar="Cancelar"
      tipo="danger"
      @confirmar="eliminarAlbumConfirmado"
      @cancelar="cancelarEliminarAlbum"
    />

    <ModalConfirmacion
      :visible="mostrarModalEliminarFoto"
      titulo="¿Eliminar foto?"
      mensaje="Esta acción eliminará la foto permanentemente."
      textoConfirmar="Eliminar"
      textoCancelar="Cancelar"
      tipo="danger"
      @confirmar="eliminarFotoConfirmado"
      @cancelar="cancelarEliminarFoto"
    />

    <ModalFoto
      :visible="modalAbierto"
      :foto="fotoModal"
      :indice="indiceModal"
      :total="fotosFiltradas.length"
      @cerrar="cerrarModal"
      @anterior="anteriorFoto"
      @siguiente="siguienteFoto"
    />

    <footer class="footer">
      <div class="footer-content">
        <p>
          <svg class="icon" viewBox="0 0 24 24">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            <line x1="8" y1="7" x2="16" y2="7"/>
            <line x1="8" y1="11" x2="16" y2="11"/>
            <line x1="8" y1="15" x2="12" y2="15"/>
          </svg>
          <span>{{ new Date().getFullYear() }} Mi Cuaderno</span>
        </p>
        <span class="footer-divider">·</span>
        <p>
          <span>{{ albumes.length }} cuaderno{{ albumes.length !== 1 ? 's' : '' }}</span>
        </p>
        <span class="footer-divider">·</span>
        <p>
          <span>{{ totalFotos }} foto{{ totalFotos !== 1 ? 's' : '' }}</span>
        </p>
      </div>
    </footer>

  </div>
</template>

<script>
import ModalConfirmacion from './ModalConfirmacion.vue'
import ModalFoto from './ModalFoto.vue'
import ModalCrearAlbum from './ModalCrearAlbum.vue'
import ModalEditarAlbum from './ModalEditarAlbum.vue'
import ModalSubirFoto from './ModalSubirFoto.vue'
import api from '../services/api'
import { useAuthStore } from '../stores/auth'

export default {
  name: 'AlbumCuaderno',
  
  components: {
    ModalConfirmacion,
    ModalFoto,
    ModalCrearAlbum,
    ModalEditarAlbum,
    ModalSubirFoto
  },
  
  emits: ['alternar-tema'],
  
  data() {
    return {
      albumes: [],
      albumActivo: null,
      busqueda: '',
      opcionesFiltro: [
        { valor: 'todas', etiqueta: 'Todas' },
        { valor: 'favoritas', etiqueta: 'Favoritas' }
      ],
      filtroActivo: 'todas',
      mostrarModalCrear: false,
      mostrarModalEditar: false,
      albumEditando: null,
      mostrarModalSubir: false,
      archivoSeleccionado: null,
      archivosPendientes: [],
      errorSubida: '',
      mostrarModalEliminarAlbum: false,
      albumAEliminar: null,
      mostrarModalEliminarFoto: false,
      fotoAEliminar: null,
      modalAbierto: false,
      indiceModal: null,
      cargando: false,
      cargandoFotos: false,
      colores: [
        '#ede4ff', '#dcc8f8', '#c8b0f0', '#b094e8',
        '#fce7f3', '#fbcfe8', '#f9a8d4',
        '#d1fae5', '#a7f3d0',
        '#fef3c7', '#fde68a',
        '#dbeafe', '#bfdbfe'
      ],
      emojis: ['📓', '📘', '📙', '📗', '📒', '📕', '📔', '📚', '🌸', '🌊', '⭐', '🌈', '🎀', '💎', '🌺', '🦋', '🌙', '☀️', '🍀']
    }
  },
  
  computed: {
    albumActual() {
      return this.albumes.find(a => a.id === this.albumActivo)
    },
    fotosFiltradas() {
      if (!this.albumActual || !this.albumActual.fotos) return []
      let resultado = [...this.albumActual.fotos]
      if (this.filtroActivo === 'favoritas') {
        resultado = resultado.filter(f => f.favorita)
      }
      if (this.busqueda.trim()) {
        const termino = this.busqueda.toLowerCase().trim()
        resultado = resultado.filter(f => 
          f.nombre.toLowerCase().includes(termino)
        )
      }
      return resultado
    },
    fotoModal() {
      if (this.indiceModal !== null && this.fotosFiltradas[this.indiceModal]) {
        return this.fotosFiltradas[this.indiceModal]
      }
      return null
    },
    totalFotos() {
      return this.albumes.reduce((total, album) => total + (album.fotos ? album.fotos.length : 0), 0)
    }
  },
  
  mounted() {
    this.cargarAlbumes()
  },
  
  methods: {
    ajustarColor(color) {
      const hex = color.replace('#', '')
      const r = parseInt(hex.substring(0, 2), 16)
      const g = parseInt(hex.substring(2, 4), 16)
      const b = parseInt(hex.substring(4, 6), 16)
      const nuevoR = Math.floor(r * 0.7)
      const nuevoG = Math.floor(g * 0.7)
      const nuevoB = Math.floor(b * 0.7)
      return `#${nuevoR.toString(16).padStart(2, '0')}${nuevoG.toString(16).padStart(2, '0')}${nuevoB.toString(16).padStart(2, '0')}`
    },
    
    formatearFecha(fecha) {
      if (!fecha) return ''
      const d = new Date(fecha)
      return d.toLocaleDateString('es-ES', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
      })
    },

    handleLogoError() {
      const logo = this.$el.querySelector('.logo-img')
      if (logo) {
        logo.style.display = 'none'
      }
    },
    
    // ===== LOGOUT =====
    handleLogout() {
      const authStore = useAuthStore()
      authStore.logout()
    },
    
    // ===== CARGAR ÁLBUMES =====
    async cargarAlbumes() {
      this.cargando = true
      try {
        const response = await api.get('/albumes')
        if (response.data.success) {
          this.albumes = response.data.albumes
        }
      } catch (error) {
        console.error('Error al cargar álbumes:', error)
      } finally {
        this.cargando = false
      }
    },
    
    async cargarFotos(albumId) {
      this.cargandoFotos = true
      try {
        const response = await api.get('/albumes')
        if (response.data.success) {
          const album = response.data.albumes.find(a => a.id === albumId)
          if (album) {
            const index = this.albumes.findIndex(a => a.id === albumId)
            if (index !== -1) {
              this.albumes[index].fotos = album.fotos || []
            }
          }
        }
      } catch (error) {
        console.error('Error al cargar fotos:', error)
      } finally {
        this.cargandoFotos = false
      }
    },
    
    // ===== CREAR ÁLBUM =====
    abrirModalCrear() {
      this.mostrarModalCrear = true
    },
    cerrarModalCrear() {
      this.mostrarModalCrear = false
    },
    async crearAlbum(datos) {
      try {
        const response = await api.post('/albumes', {
          nombre: datos.nombre,
          color: datos.color,
          emoji: datos.emoji
        })
        if (response.data.success) {
          this.albumes.unshift(response.data.album)
        }
      } catch (error) {
        console.error('Error al crear álbum:', error)
      }
    },
    
    // ===== EDITAR ÁLBUM =====
    abrirModalEditar(id) {
      const album = this.albumes.find(a => a.id === id)
      if (album) {
        this.albumEditando = album
        this.mostrarModalEditar = true
      }
    },
    cerrarModalEditar() {
      this.mostrarModalEditar = false
      this.albumEditando = null
    },
    async guardarEdicionAlbum(datos) {
      if (this.albumEditando) {
        try {
          const response = await api.put(`/albumes/${this.albumEditando.id}`, {
            nombre: datos.nombre,
            color: datos.color,
            emoji: datos.emoji
          })
          if (response.data.success) {
            this.albumEditando.nombre = datos.nombre
            this.albumEditando.emoji = datos.emoji
            this.albumEditando.color = datos.color
          }
        } catch (error) {
          console.error('Error al editar álbum:', error)
        }
      }
    },
    
    // ===== ELIMINAR ÁLBUM =====
    confirmarEliminarAlbum(id) {
      this.albumAEliminar = id
      this.mostrarModalEliminarAlbum = true
    },
    async eliminarAlbumConfirmado() {
      if (this.albumAEliminar) {
        try {
          const response = await api.delete(`/albumes/${this.albumAEliminar}`)
          if (response.data.success) {
            this.albumes = this.albumes.filter(a => a.id !== this.albumAEliminar)
            if (this.albumActivo === this.albumAEliminar) {
              this.albumActivo = null
            }
          }
        } catch (error) {
          console.error('Error al eliminar álbum:', error)
        }
      }
      this.cancelarEliminarAlbum()
    },
    cancelarEliminarAlbum() {
      this.mostrarModalEliminarAlbum = false
      this.albumAEliminar = null
    },
    
    // ===== ÁLBUMES =====
    abrirAlbum(id) {
      this.albumActivo = id
      this.busqueda = ''
      this.filtroActivo = 'todas'
      this.cargarFotos(id)
    },
    cerrarAlbum() {
      this.albumActivo = null
      this.busqueda = ''
      this.filtroActivo = 'todas'
    },
    
    // ===== SUBIR FOTOS =====
    abrirSelector() {
      if (!this.albumActivo) return
      this.$refs.inputArchivo.click()
    },
    subirFotos(event) {
      const archivos = event.target.files
      if (!archivos || archivos.length === 0) return
      const archivosValidos = Array.from(archivos).filter(archivo => archivo.type.startsWith('image/'))
      if (archivosValidos.length === 0) return
      this.archivosPendientes = archivosValidos
      this.procesarSiguienteArchivo()
      this.$refs.inputArchivo.value = ''
    },
    procesarSiguienteArchivo() {
      if (this.archivosPendientes.length === 0) {
        this.cerrarModalSubir()
        return
      }
      this.archivoSeleccionado = this.archivosPendientes.shift()
      this.mostrarModalSubir = true
    },
    async subirFotoConNombre(nombreFoto) {
      this.errorSubida = ''
      const album = this.albumActual
      if (!album || !this.archivoSeleccionado) return
      const reader = new FileReader()
      reader.onload = async (e) => {
        try {
          const response = await api.post(`/albumes/${album.id}/fotos`, {
            url: e.target.result,
            nombre: nombreFoto.trim()
          })
          if (response.data.success) {
            if (!album.fotos) album.fotos = []
            album.fotos.unshift(response.data.foto)
          } else {
            this.errorSubida = response.data?.error || response.data?.message || 'Error al subir la foto'
          }
        } catch (error) {
          console.error('Error al subir foto:', error)
          this.errorSubida = 'Error de conexión al subir la foto'
        }
        this.procesarSiguienteArchivo()
      }
      reader.onerror = () => {
        this.errorSubida = 'No se pudo leer el archivo. Intenta con otra imagen.'
        this.procesarSiguienteArchivo()
      }
      reader.readAsDataURL(this.archivoSeleccionado)
    },
    cerrarModalSubir() {
      this.mostrarModalSubir = false
      this.archivoSeleccionado = null
    },
    
    // ===== FAVORITOS =====
    async toggleFavorito(index) {
      const album = this.albumActual
      if (!album || !album.fotos) return
      const foto = this.fotosFiltradas[index]
      try {
        const response = await api.put(`/fotos/${foto.id}/favorita`)
        if (response.data.success) {
          const fotoReal = album.fotos.find(f => f.id === foto.id)
          if (fotoReal) {
            fotoReal.favorita = !fotoReal.favorita
          }
        }
      } catch (error) {
        console.error('Error al cambiar favorito:', error)
      }
    },
    
    // ===== ELIMINAR FOTO =====
    confirmarEliminarFoto(index) {
      this.fotoAEliminar = index
      this.mostrarModalEliminarFoto = true
    },
    async eliminarFotoConfirmado() {
      const album = this.albumActual
      if (!album || !album.fotos) return
      if (this.fotoAEliminar !== null) {
        const foto = this.fotosFiltradas[this.fotoAEliminar]
        try {
          const response = await api.delete(`/fotos/${foto.id}`)
          if (response.data.success) {
            album.fotos = album.fotos.filter(f => f.id !== foto.id)
          }
        } catch (error) {
          console.error('Error al eliminar foto:', error)
        }
      }
      this.cancelarEliminarFoto()
    },
    cancelarEliminarFoto() {
      this.mostrarModalEliminarFoto = false
      this.fotoAEliminar = null
    },
    
    // ===== MODAL FOTO =====
    abrirModal(index) {
      this.indiceModal = index
      this.modalAbierto = true
      document.body.style.overflow = 'hidden'
    },
    cerrarModal() {
      this.modalAbierto = false
      this.indiceModal = null
      document.body.style.overflow = 'auto'
    },
    anteriorFoto() {
      if (this.indiceModal > 0) this.indiceModal--
    },
    siguienteFoto() {
      if (this.indiceModal < this.fotosFiltradas.length - 1) this.indiceModal++
    },
    
    obtenerConteo(filtro) {
      const album = this.albumActual
      if (!album || !album.fotos) return 0
      if (filtro === 'todas') return album.fotos.length
      if (filtro === 'favoritas') return album.fotos.filter(f => f.favorita).length
      return 0
    }
  }
}
</script>

<style scoped>
.album-container {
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
  .album-container {
    padding: 16px 18px;
    border-radius: 0;
    margin: 0;
    min-height: 100vh;
  }
}

.header-cuaderno {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-bottom: 20px;
  border-bottom: 2px solid var(--border-color);
  margin-bottom: 24px;
  flex-shrink: 0;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 14px;
}

.logo-container {
  display: flex;
  align-items: center;
  flex-shrink: 0;
}

.logo-img {
  width: 44px;
  height: 44px;
  object-fit: contain;
  border-radius: 10px;
  flex-shrink: 0;
  transition: var(--transition);
}

.logo-img:hover {
  transform: scale(1.05) rotate(-3deg);
}

.header-left h1 {
  font-size: 24px;
  font-weight: 700;
  color: var(--text-primary);
  line-height: 1.2;
}

.header-sub {
  font-size: 13px;
  color: var(--text-muted);
  display: block;
}

.header-actions {
  display: flex;
  gap: 8px;
}

.btn-perfil {
  padding: 8px;
  border: none;
  background: var(--bg-input);
  border-radius: 50%;
  cursor: pointer;
  transition: var(--transition);
  color: var(--text-secondary);
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-perfil:hover {
  background: var(--violet-100);
  transform: scale(1.05);
}

.btn-tema {
  padding: 8px;
  border: none;
  background: var(--bg-input);
  border-radius: 50%;
  cursor: pointer;
  transition: var(--transition);
  color: var(--text-secondary);
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-tema:hover {
  background: var(--violet-100);
  transform: rotate(20deg);
}

.btn-logout {
  padding: 8px;
  border: none;
  background: rgba(239, 68, 68, 0.1);
  border-radius: 50%;
  cursor: pointer;
  transition: var(--transition);
  color: var(--danger);
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-logout:hover {
  background: rgba(239, 68, 68, 0.2);
  transform: scale(1.05);
}

.crear-cuaderno {
  margin-bottom: 20px;
  display: flex;
  justify-content: flex-start;
}

.vista-cuadernos {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.grid-cuadernos {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
  gap: 18px;
}

.vista-cuadernos:has(.mensaje-vacio) {
  justify-content: center;
  align-items: center;
}

.mensaje-vacio {
  grid-column: 1 / -1;
  text-align: center;
  padding: 60px 20px;
  color: var(--text-muted);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.vacio-icono {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--violet-100), var(--violet-200));
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 4px;
}

.vacio-icono svg {
  width: 36px;
  height: 36px;
  stroke: var(--violet-600);
}

.mensaje-vacio h3 {
  font-size: 20px;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 2px;
}

.mensaje-vacio p {
  font-size: 14px;
  color: var(--text-muted);
  max-width: 320px;
  margin: 0 auto;
}

.btn-primero {
  margin-top: 12px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  border: none;
  border-radius: var(--radius);
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.25);
}

.btn-primero:hover {
  transform: translateY(-1px);
  box-shadow: 0 8px 24px rgba(124, 58, 237, 0.35);
}

.btn-primero .icon {
  width: 18px;
  height: 18px;
}

.grid-cuadernos {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
  gap: 18px;
}

@media (max-width: 500px) {
  .grid-cuadernos {
    grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
    gap: 12px;
  }
}

.album-card {
  background: var(--bg-card);
  border-radius: var(--radius-lg);
  border: 3px solid var(--border-color);
  overflow: hidden;
  cursor: pointer;
  transition: var(--transition);
  position: relative;
}

.album-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-md);
}

.album-portada {
  aspect-ratio: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

.portada-imagen {
  width: 100%;
  height: 100%;
  object-fit: cover;
  position: absolute;
  top: 0;
  left: 0;
}

.album-emoji-esquina {
  position: absolute;
  top: 8px;
  right: 8px;
  font-size: 16px;
  line-height: 1;
  z-index: 2;
  background: transparent;
  backdrop-filter: none;
  padding: 0;
  border: none;
  box-shadow: none;
  display: flex;
  align-items: center;
  justify-content: center;
  text-shadow: 0 1px 4px rgba(0, 0, 0, 0.15);
  transition: var(--transition);
}

.album-card:hover .album-emoji-esquina {
  transform: scale(1.1);
}

.album-badge {
  position: absolute;
  bottom: 8px;
  right: 8px;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(4px);
  color: white;
  font-size: 11px;
  font-weight: 600;
  padding: 2px 10px;
  border-radius: 12px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  min-width: 20px;
  text-align: center;
  z-index: 2;
  font-family: 'Quicksand', sans-serif;
  letter-spacing: 0.3px;
}

.album-info {
  padding: 10px 12px;
}

.album-info h3 {
  font-size: 14px;
  font-weight: 600;
  color: var(--text-primary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  font-family: 'Quicksand', sans-serif;
}

.album-acciones {
  position: absolute;
  top: 6px;
  left: 6px;
  display: flex;
  gap: 4px;
  opacity: 0;
  transition: var(--transition);
  z-index: 3;
}

.album-card:hover .album-acciones {
  opacity: 1;
}

.btn-editar-album,
.btn-eliminar-album {
  padding: 4px;
  border: none;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.9);
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-editar-album:hover,
.btn-eliminar-album:hover {
  background: var(--violet-100);
  transform: scale(1.1);
}

.btn-editar-album .icon,
.btn-eliminar-album .icon {
  width: 16px;
  height: 16px;
  color: var(--violet-600);
}

.mensaje-vacio {
  grid-column: 1 / -1;
  text-align: center;
  padding: 60px 20px;
  color: var(--text-muted);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
}

.vacio-icono {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--violet-100), var(--violet-200));
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 4px;
}

.vacio-icono svg {
  width: 36px;
  height: 36px;
  stroke: var(--violet-600);
}

.mensaje-vacio h3 {
  font-size: 20px;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 2px;
}

.mensaje-vacio p {
  font-size: 14px;
  color: var(--text-muted);
  max-width: 320px;
  margin: 0 auto;
}

.btn-primero {
  margin-top: 12px;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  border: none;
  border-radius: var(--radius);
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.25);
}

.btn-primero:hover {
  transform: translateY(-1px);
  box-shadow: 0 8px 24px rgba(124, 58, 237, 0.35);
}

.btn-primero .icon {
  width: 18px;
  height: 18px;
}

.vista-album {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.album-header {
  display: flex;
  align-items: center;
  gap: 12px;
  margin-bottom: 16px;
  flex-shrink: 0;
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

.btn-volver .icon {
  width: 18px;
  height: 18px;
}

.album-header h2 {
  flex: 1;
  font-size: 20px;
  font-weight: 700;
  color: var(--text-primary);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 6px;
}

.album-header h2:hover .editar-hint {
  opacity: 1;
}

.editar-hint {
  font-size: 14px;
  opacity: 0;
  transition: var(--transition);
  color: var(--text-muted);
}

.header-acciones {
  display: flex;
  gap: 8px;
  flex-shrink: 0;
}

.btn-editar-header {
  padding: 8px 10px;
  border: none;
  border-radius: var(--radius);
  background: var(--violet-100);
  color: var(--text-secondary);
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-editar-header:hover {
  background: var(--violet-200);
  transform: scale(1.02);
}

.btn-editar-header .icon {
  width: 18px;
  height: 18px;
}

.btn-subir {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 8px 16px;
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  border: none;
  border-radius: var(--radius);
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
  font-weight: 600;
  font-size: 13px;
}

.btn-subir:hover {
  transform: scale(1.02);
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.3);
}

.btn-subir .icon {
  width: 18px;
  height: 18px;
}

.controles-album {
  display: flex;
  gap: 12px;
  margin-bottom: 16px;
  flex-wrap: wrap;
  flex-shrink: 0;
}

.buscador {
  display: flex;
  align-items: center;
  gap: 10px;
  flex: 1;
  min-width: 180px;
  background: var(--bg-input);
  border: 2px solid var(--border-color);
  border-radius: var(--radius);
  padding: 0 14px;
  transition: var(--transition);
}

.buscador:focus-within {
  border-color: var(--violet-400);
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.08);
}

.buscador .icon {
  color: var(--text-muted);
  width: 20px;
  height: 20px;
}

.input-buscar {
  flex: 1;
  padding: 10px 0;
  background: transparent;
  border: none;
  color: var(--text-primary);
  font-size: 14px;
  font-family: 'Quicksand', sans-serif;
  outline: none;
}

.filtros {
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
}

.filtro-btn {
  display: flex;
  align-items: center;
  gap: 4px;
  padding: 8px 16px;
  background: var(--bg-input);
  border: 1px solid var(--border-color);
  border-radius: 20px;
  font-size: 13px;
  font-weight: 500;
  color: var(--text-secondary);
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
}

.filtro-btn:hover {
  background: var(--violet-100);
}

.filtro-btn.activo {
  background: var(--violet-600);
  color: white;
  border-color: var(--violet-600);
}

.filtro-btn .badge {
  background: rgba(255, 255, 255, 0.2);
  padding: 0 8px;
  border-radius: 12px;
  font-size: 11px;
  font-weight: 600;
}

.input-oculto {
  display: none;
}

.galeria {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 14px;
  flex: 1;
  align-content: start;
}

@media (max-width: 500px) {
  .galeria {
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 10px;
  }
}

.foto-item {
  position: relative;
  aspect-ratio: 1;
  border-radius: var(--radius);
  overflow: hidden;
  background: var(--bg-input);
  cursor: pointer;
  border: 2px solid var(--border-color);
  transition: var(--transition);
}

.foto-item:hover {
  transform: scale(1.02);
  border-color: var(--violet-400);
  box-shadow: var(--shadow-md);
}

.foto-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.foto-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  padding: 10px 12px;
  background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 6px;
  opacity: 0;
  transition: var(--transition);
}

.foto-item:hover .foto-overlay {
  opacity: 1;
}

.foto-nombre {
  font-size: 12px;
  font-weight: 500;
  color: white;
  flex: 1;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.foto-fecha {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 10px;
  color: rgba(255, 255, 255, 0.8);
}
.foto-fecha .icon {
  width: 14px;
  height: 14px;
}

.btn-favorito,
.btn-eliminar-foto {
  padding: 4px;
  border: none;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-favorito:hover,
.btn-eliminar-foto:hover {
  background: rgba(255, 255, 255, 0.4);
  transform: scale(1.1);
}

.btn-favorito .icon {
  width: 18px;
  height: 18px;
  color: white;
}
.btn-favorito .icon[fill="currentColor"] {
  color: #f59e0b;
}

.btn-eliminar-foto .icon {
  width: 18px;
  height: 18px;
  color: white;
}

.mensaje-vacio-fotos {
  grid-column: 1 / -1;
  text-align: center;
  padding: 60px 20px;
  color: var(--text-muted);
}

.mensaje-vacio-fotos .icon {
  color: var(--violet-300);
  width: 56px;
  height: 56px;
  margin-bottom: 12px;
}

.mensaje-vacio-fotos h3 {
  font-size: 18px;
  font-weight: 600;
  color: var(--text-secondary);
  margin-bottom: 4px;
}

.mensaje-vacio-fotos p {
  font-size: 14px;
}

.contador-fotos {
  text-align: center;
  font-size: 13px;
  color: var(--text-muted);
  padding: 12px 0;
  flex-shrink: 0;
}

.footer {
  margin-top: 24px;
  padding-top: 16px;
  border-top: 2px solid var(--border-color);
  flex-shrink: 0;
  text-align: center;
}

.footer-content {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  flex-wrap: wrap;
  font-size: 13px;
  color: var(--text-muted);
}

.footer-content p {
  display: flex;
  align-items: center;
  gap: 6px;
  margin: 0;
}

.footer-content .icon {
  width: 16px;
  height: 16px;
  color: var(--violet-400);
}

.footer-divider {
  color: var(--border-color);
  font-weight: 300;
}

@media (max-width: 480px) {
  .footer-content {
    font-size: 12px;
    gap: 4px;
  }
  .footer-divider {
    display: none;
  }
  .footer-content p {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 600px) {
  .album-container {
    padding: 12px 14px;
  }
  
  .logo-img {
    width: 34px;
    height: 34px;
  }
  
  .header-left h1 {
    font-size: 20px;
  }
  
  .album-header {
    flex-wrap: wrap;
  }
  
  .album-header h2 {
    order: 3;
    width: 100%;
    text-align: center;
    font-size: 18px;
  }
  
  .btn-volver {
    order: 1;
  }
  
  .header-acciones {
    order: 2;
  }
  
  .controles-album {
    flex-direction: column;
  }
  
  .buscador {
    min-width: 100%;
  }
  
  .filtros {
    justify-content: center;
  }
  
  .foto-overlay {
    opacity: 1;
    background: linear-gradient(transparent, rgba(0, 0, 0, 0.6));
  }
  
  .album-acciones {
    opacity: 1;
  }
}

.subida-error {
  position: fixed;
  bottom: 24px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(239, 68, 68, 0.95);
  color: white;
  padding: 12px 24px;
  border-radius: 12px;
  font-size: 14px;
  font-weight: 600;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
  z-index: 10000;
  animation: slideUp 0.3s ease;
}

@keyframes slideUp {
  from { opacity: 0; transform: translateX(-50%) translateY(20px); }
  to { opacity: 1; transform: translateX(-50%) translateY(0); }
}
</style>