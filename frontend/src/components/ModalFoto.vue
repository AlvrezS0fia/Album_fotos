<template>
  <div v-if="visible" class="modal-foto" @click.self="cerrar">
    <div class="modal-foto-contenido zoom-in">
      
      <button class="btn-cerrar" @click="cerrar">
        <svg class="icon" viewBox="0 0 24 24">
          <line x1="18" y1="6" x2="6" y2="18"/>
          <line x1="6" y1="6" x2="18" y2="18"/>
        </svg>
      </button>
      
      <button class="btn-descargar" @click="descargarFoto" title="Descargar foto">
        <svg class="icon" viewBox="0 0 24 24">
          <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
          <polyline points="7 10 12 15 17 10"/>
          <line x1="12" y1="15" x2="12" y2="3"/>
        </svg>
      </button>
      
      <button class="btn-nav btn-prev" @click="anterior" v-if="total > 1">
        <svg class="icon" viewBox="0 0 24 24">
          <polyline points="15 18 9 12 15 6"/>
        </svg>
      </button>
      
      <button class="btn-nav btn-next" @click="siguiente" v-if="total > 1">
        <svg class="icon" viewBox="0 0 24 24">
          <polyline points="9 18 15 12 9 6"/>
        </svg>
      </button>
      
      <div class="modal-foto-imagen">
        <img :src="foto?.url" :alt="foto?.nombre" />
      </div>
      
      <div class="modal-foto-info">
        <span class="modal-foto-nombre">{{ foto?.nombre }}</span>
        <span class="modal-foto-fecha">
          <svg class="icon" viewBox="0 0 24 24">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          {{ formatearFecha(foto?.fecha) }}
        </span>
        <span class="modal-foto-indice">{{ indice + 1 }} / {{ total }}</span>
      </div>
      
    </div>
  </div>
</template>

<script>
export default {
  name: 'ModalFoto',
  
  props: {
    visible: Boolean,
    foto: Object,
    indice: Number,
    total: Number
  },
  
  emits: ['cerrar', 'anterior', 'siguiente'],
  
  methods: {
    cerrar() {
      this.$emit('cerrar')
    },
    anterior() {
      this.$emit('anterior')
    },
    siguiente() {
      this.$emit('siguiente')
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
    descargarFoto() {
      if (!this.foto) return
      const link = document.createElement('a')
      link.href = this.foto.url
      link.download = `${this.foto.nombre || 'foto'}.jpg`
      document.body.appendChild(link)
      link.click()
      document.body.removeChild(link)
    }
  }
}
</script>

<style scoped>
.modal-foto {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.85);
  backdrop-filter: blur(16px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  padding: 20px;
}

.modal-foto-contenido {
  position: relative;
  max-width: 90%;
  max-height: 90%;
  display: flex;
  flex-direction: column;
  align-items: center;
  background: var(--bg-card);
  border-radius: var(--radius-xl);
  overflow: hidden;
  box-shadow: var(--shadow-lg);
  border: 1px solid rgba(124, 58, 237, 0.1);
}

.btn-cerrar {
  position: absolute;
  top: 12px;
  right: 12px;
  padding: 8px;
  border: none;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.5);
  color: white;
  cursor: pointer;
  transition: var(--transition);
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-cerrar:hover {
  background: rgba(0, 0, 0, 0.8);
  transform: scale(1.1);
}

.btn-cerrar .icon {
  width: 24px;
  height: 24px;
  stroke: white;
}

.btn-descargar {
  position: absolute;
  top: 12px;
  right: 56px;
  padding: 8px;
  border: none;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.5);
  color: white;
  cursor: pointer;
  transition: var(--transition);
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-descargar:hover {
  background: rgba(0, 0, 0, 0.8);
  transform: scale(1.1);
}

.btn-descargar .icon {
  width: 24px;
  height: 24px;
  stroke: white;
}

.btn-nav {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  padding: 12px 16px;
  border: none;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.5);
  color: white;
  cursor: pointer;
  transition: var(--transition);
  z-index: 10;
  display: flex;
  align-items: center;
  justify-content: center;
}

.btn-nav:hover {
  background: rgba(0, 0, 0, 0.8);
  transform: translateY(-50%) scale(1.1);
}

.btn-nav .icon {
  width: 24px;
  height: 24px;
  stroke: white;
}

.btn-prev { left: 12px; }
.btn-next { right: 12px; }

.modal-foto-imagen {
  width: 100%;
  max-height: 70vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: var(--bg-input);
}

.modal-foto-imagen img {
  width: 100%;
  height: auto;
  max-height: 70vh;
  object-fit: contain;
}

.modal-foto-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
  padding: 12px 20px;
  background: var(--bg-card);
  border-top: 1px solid var(--border-color);
  gap: 12px;
  flex-wrap: wrap;
}

.modal-foto-nombre {
  font-size: 14px;
  font-weight: 600;
  color: var(--text-primary);
  flex: 1;
}

.modal-foto-fecha {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 13px;
  color: var(--text-muted);
}
.modal-foto-fecha .icon { width: 16px; height: 16px; }

.modal-foto-indice {
  font-size: 13px;
  color: var(--text-muted);
}

@media (max-width: 480px) {
  .modal-foto-contenido {
    max-width: 100%;
    max-height: 100%;
    border-radius: 0;
  }
  .btn-nav { padding: 8px 12px; }
  .btn-nav .icon { width: 18px; height: 18px; }
  .btn-prev { left: 4px; }
  .btn-next { right: 4px; }
  .modal-foto-info { flex-direction: column; align-items: center; gap: 4px; }
  .btn-descargar { right: 48px; top: 8px; padding: 6px; }
}
</style>