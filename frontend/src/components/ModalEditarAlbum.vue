<template>
  <div v-if="visible" class="modal-overlay" @click.self="cerrar">
    <div class="modal-container zoom-in">
      
      <div class="modal-icono">
        <svg class="icono" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
          <polyline points="17 8 12 3 7 8"/>
          <line x1="12" y1="3" x2="12" y2="15"/>
        </svg>
      </div>
      
      <h3 class="modal-titulo">Subir foto</h3>
      <p class="modal-subtitulo">Personaliza el nombre de tu foto</p>
      
      <div class="modal-form">
        <div v-if="previewUrl" class="preview-foto">
          <img :src="previewUrl" alt="Vista previa" />
        </div>
        
        <div class="form-group">
          <label for="nombreFoto">Nombre de la foto</label>
          <div class="input-wrapper">
            <input 
              id="nombreFoto"
              v-model="nombreFoto" 
              type="text"
              placeholder="Ej: Atardecer en la playa"
              class="input-nombre"
              @keyup.enter="confirmar"
              maxlength="50"
              autofocus
            />
            <span class="contador-caracteres">{{ nombreFoto.length }}/50</span>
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
          <button class="btn-confirmar" @click="confirmar" :disabled="!nombreFoto.trim()">
            <svg class="icon" viewBox="0 0 24 24">
              <polyline points="20 6 9 17 4 12"/>
            </svg>
            Subir foto
          </button>
        </div>
      </div>
      
    </div>
  </div>
</template>

<script>
export default {
  name: 'ModalSubirFoto',
  
  props: {
    visible: Boolean,
    archivo: { type: File, default: null }
  },
  
  emits: ['subir', 'cancelar'],
  
  data() {
    return {
      nombreFoto: '',
      previewUrl: null
    }
  },
  
  watch: {
    visible(valor) {
      if (valor && this.archivo) {
        this.nombreFoto = this.archivo.name.replace(/\.[^/.]+$/, '')
        this.previewUrl = URL.createObjectURL(this.archivo)
        this.$nextTick(() => {
          const input = document.getElementById('nombreFoto')
          if (input) {
            input.focus()
            input.select()
          }
        })
      }
    }
  },
  
  methods: {
    confirmar() {
      const nombre = this.nombreFoto.trim()
      if (!nombre) return
      this.$emit('subir', nombre)
      this.cerrar()
    },
    cerrar() {
      this.$emit('cancelar')
      if (this.previewUrl) {
        URL.revokeObjectURL(this.previewUrl)
        this.previewUrl = null
      }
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
  max-width: 520px;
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

.preview-foto {
  width: 100%;
  aspect-ratio: 16/9;
  border-radius: var(--radius);
  overflow: hidden;
  background: var(--bg-input);
  border: 2px solid var(--border-color);
}
.preview-foto img {
  width: 100%;
  height: 100%;
  object-fit: cover;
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
  .modal-titulo { font-size: 20px; }
  .modal-acciones { flex-direction: column; }
  .modal-acciones button { padding: 14px 20px; }
}
</style>