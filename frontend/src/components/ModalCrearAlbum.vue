<template>
  <div v-if="visible" class="modal-overlay" @click.self="cerrar">
    <div class="modal-container zoom-in">
      
      <div class="previsualizacion">
        <div class="preview-portada" :style="{ 
          background: `linear-gradient(135deg, ${colorSeleccionado}, ${ajustarColor(colorSeleccionado)})`,
          borderColor: colorSeleccionado
        }">
          <span class="preview-emoji">{{ emojiSeleccionado }}</span>
          <span class="preview-nombre">{{ nombre || 'Mi Cuaderno' }}</span>
          <span class="preview-cantidad">0 fotos</span>
        </div>
        <p class="preview-label">Vista previa</p>
      </div>

      <div class="modal-icono">
        <svg class="icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
          <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
          <line x1="8" y1="7" x2="16" y2="7"/>
          <line x1="8" y1="11" x2="16" y2="11"/>
          <line x1="8" y1="15" x2="12" y2="15"/>
        </svg>
      </div>
      
      <h3 class="modal-titulo">Nuevo cuaderno</h3>
      <p class="modal-subtitulo">Personaliza tu cuaderno de fotos</p>
      
      <div class="modal-form">
        <div class="form-group">
          <label for="nombreCuaderno">Nombre del cuaderno</label>
          <div class="input-wrapper">
            <input 
              id="nombreCuaderno"
              v-model="nombre" 
              type="text"
              placeholder="Ej: Vacaciones 2024"
              class="input-nombre"
              @keyup.enter="confirmar"
              maxlength="30"
              autofocus
            />
            <span class="contador-caracteres">{{ nombre.length }}/30</span>
          </div>
        </div>
        
        <div class="form-group">
          <label>Elige un ícono</label>
          <div class="selector-emoji">
            <button 
              v-for="emoji in emojisDisponibles" 
              :key="emoji"
              class="btn-emoji"
              :class="{ activo: emojiSeleccionado === emoji }"
              @click="emojiSeleccionado = emoji"
            >
              {{ emoji }}
            </button>
          </div>
          <span class="seleccionado">Ícono: <strong>{{ emojiSeleccionado }}</strong></span>
        </div>
        
        <div class="form-group">
          <label>Elige un color</label>
          <div class="selector-color">
            <button 
              v-for="color in coloresDisponibles" 
              :key="color"
              class="btn-color"
              :style="{ background: color }"
              :class="{ activo: colorSeleccionado === color }"
              @click="colorSeleccionado = color"
            />
          </div>
          <span class="seleccionado">
            Color: 
            <span class="color-muestra" :style="{ background: colorSeleccionado }"></span>
            <strong>{{ colorSeleccionado }}</strong>
          </span>
        </div>
      </div>
      
      <div class="modal-acciones">
        <button class="btn-cancelar" @click="cerrar">
          <svg class="icon" viewBox="0 0 24 24">
            <line x1="18" y1="6" x2="6" y2="18"/>
            <line x1="6" y1="6" x2="18" y2="18"/>
          </svg>
          Cancelar
        </button>
        <button class="btn-confirmar" @click="confirmar" :disabled="!nombre.trim()">
          <svg class="icon" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"/>
          </svg>
          Crear cuaderno
        </button>
      </div>
      
    </div>
  </div>
</template>

<script>
export default {
  name: 'ModalCrearAlbum',
  
  props: {
    visible: Boolean,
    emojisDisponibles: {
      type: Array,
      default: () => ['📓', '📘', '📙', '📗', '📒', '📕', '📔', '📚', '🌸', '🌊', '⭐', '🌈', '🎀', '💎', '🌺', '🦋', '🌙', '☀️', '🍀']
    },
    coloresDisponibles: {
      type: Array,
      default: () => [
        '#ede4ff', '#dcc8f8', '#c8b0f0', '#b094e8',
        '#fce7f3', '#fbcfe8', '#f9a8d4',
        '#d1fae5', '#a7f3d0',
        '#fef3c7', '#fde68a',
        '#dbeafe', '#bfdbfe'
      ]
    }
  },
  
  emits: ['crear', 'cancelar'],
  
  data() {
    return {
      nombre: '',
      emojiSeleccionado: '📓',
      colorSeleccionado: '#ede4ff'
    }
  },
  
  watch: {
    visible(valor) {
      if (valor) {
        this.nombre = ''
        this.emojiSeleccionado = this.emojisDisponibles[0] || '📓'
        this.colorSeleccionado = this.coloresDisponibles[0] || '#ede4ff'
        this.$nextTick(() => {
          const input = document.getElementById('nombreCuaderno')
          if (input) input.focus()
        })
      }
    }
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
    
    confirmar() {
      const nombre = this.nombre.trim()
      if (!nombre) return
      this.$emit('crear', {
        nombre,
        emoji: this.emojiSeleccionado,
        color: this.colorSeleccionado
      })
      this.cerrar()
    },
    cerrar() {
      this.$emit('cancelar')
    }
  }
}
</script>

<style scoped>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.6);
  backdrop-filter: blur(12px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  padding: 20px;
}

.modal-container {
  background: var(--bg-card);
  border-radius: var(--radius-xl);
  padding: 36px 44px;
  max-width: 560px;
  width: 100%;
  max-height: 95vh;
  overflow-y: auto;
  box-shadow: var(--shadow-lg);
  border: 1px solid rgba(124, 58, 237, 0.08);
  animation: modalIn 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
}

@keyframes modalIn {
  from { opacity: 0; transform: scale(0.9) translateY(20px); }
  to { opacity: 1; transform: scale(1) translateY(0); }
}

.previsualizacion {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 20px;
}

.preview-portada {
  width: 110px;
  height: 110px;
  border-radius: var(--radius-lg);
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-shadow: var(--shadow-md);
  border: 3px solid var(--border-color);
  transition: all 0.3s ease;
}

.preview-emoji { font-size: 36px; line-height: 1; }
.preview-nombre {
  font-size: 12px;
  font-weight: 600;
  color: rgba(0, 0, 0, 0.6);
  margin-top: 4px;
  max-width: 90px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.preview-cantidad {
  font-size: 11px;
  color: rgba(0, 0, 0, 0.4);
  margin-top: 2px;
}
.preview-label {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 6px;
  font-weight: 500;
}

.modal-icono {
  width: 60px;
  height: 60px;
  margin: 0 auto 12px;
  background: linear-gradient(135deg, var(--violet-100), var(--violet-200));
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.icono { width: 30px; height: 30px; stroke: var(--violet-600); stroke-width: 2; fill: none; }

.modal-titulo {
  font-size: 24px;
  font-weight: 700;
  color: var(--text-primary);
  text-align: center;
  margin-bottom: 2px;
  font-family: 'Quicksand', sans-serif;
}

.modal-subtitulo {
  font-size: 15px;
  color: var(--text-muted);
  text-align: center;
  margin-bottom: 24px;
  font-family: 'Quicksand', sans-serif;
}

.modal-form {
  display: flex;
  flex-direction: column;
  gap: 18px;
  margin-bottom: 24px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.form-group label {
  font-size: 14px;
  font-weight: 600;
  color: var(--text-secondary);
  font-family: 'Quicksand', sans-serif;
}

.input-wrapper {
  position: relative;
  width: 100%;
}

.input-nombre {
  width: 100%;
  padding: 14px 18px;
  padding-right: 65px;
  border: 2px solid var(--border-color);
  border-radius: var(--radius);
  background: var(--bg-input);
  color: var(--text-primary);
  font-size: 16px;
  font-family: 'Quicksand', sans-serif;
  transition: var(--transition);
}

.input-nombre:focus {
  outline: none;
  border-color: var(--violet-400);
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.08);
}

.contador-caracteres {
  position: absolute;
  right: 16px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 12px;
  color: var(--text-muted);
  font-weight: 500;
}

.selector-emoji {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.btn-emoji {
  width: 42px;
  height: 42px;
  border: 2px solid var(--border-color);
  border-radius: var(--radius);
  background: var(--bg-card);
  font-size: 20px;
  cursor: pointer;
  transition: var(--transition);
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-emoji:hover {
  background: var(--violet-100);
  border-color: var(--violet-300);
  transform: scale(1.05);
}

.btn-emoji.activo {
  border-color: var(--violet-600);
  background: var(--violet-100);
  box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.15);
}

.selector-color {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.btn-color {
  width: 38px;
  height: 38px;
  border-radius: 50%;
  border: 3px solid transparent;
  cursor: pointer;
  transition: var(--transition);
}

.btn-color:hover { transform: scale(1.1); }

.btn-color.activo {
  border-color: var(--violet-600);
  box-shadow: 0 0 0 2px white, 0 0 0 4px var(--violet-600);
}

.seleccionado {
  font-size: 13px;
  color: var(--text-muted);
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 4px;
}

.color-muestra {
  display: inline-block;
  width: 20px;
  height: 20px;
  border-radius: 50%;
  border: 1px solid var(--border-color);
  flex-shrink: 0;
}

.modal-acciones {
  display: flex;
  gap: 14px;
  justify-content: center;
}

.modal-acciones button {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 14px 28px;
  border: none;
  border-radius: var(--radius);
  font-size: 15px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  font-family: 'Quicksand', sans-serif;
  flex: 1;
  justify-content: center;
}

.btn-cancelar {
  background: var(--bg-input);
  color: var(--text-secondary);
  border: 1px solid var(--border-color);
}
.btn-cancelar:hover {
  background: var(--violet-100);
  transform: scale(1.02);
}

.btn-confirmar {
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.2);
}
.btn-confirmar:hover:not(:disabled) {
  transform: scale(1.02);
  box-shadow: 0 6px 24px rgba(124, 58, 237, 0.3);
}
.btn-confirmar:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

@media (max-width: 480px) {
  .modal-container {
    padding: 24px 18px;
    max-width: 100%;
  }
  .preview-portada {
    width: 80px;
    height: 80px;
  }
  .preview-emoji { font-size: 28px; }
  .modal-titulo { font-size: 20px; }
  .modal-acciones { flex-direction: column; }
  .modal-acciones button { padding: 14px 20px; }
  .btn-emoji { width: 36px; height: 36px; font-size: 17px; }
  .btn-color { width: 32px; height: 32px; }
}
</style>