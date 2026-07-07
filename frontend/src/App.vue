<template>
  <div class="app-wrapper">
    <AlbumCuaderno @alternar-tema="alternarTema" />
  </div>
</template>

<script>
import AlbumCuaderno from './components/AlbumCuaderno.vue'

export default {
  name: 'App',
  components: { AlbumCuaderno },
  
  data() {
    return { temaOscuro: false }
  },
  
  watch: {
    temaOscuro(valor) {
      if (valor) {
        document.body.classList.add('tema-oscuro')
        localStorage.setItem('temaAlbum', 'oscuro')
      } else {
        document.body.classList.remove('tema-oscuro')
        localStorage.setItem('temaAlbum', 'claro')
      }
    }
  },
  
  mounted() {
    const tema = localStorage.getItem('temaAlbum')
    if (tema === 'oscuro') this.temaOscuro = true
  },
  
  methods: {
    alternarTema() {
      this.temaOscuro = !this.temaOscuro
    }
  }
}
</script>

<style scoped>
.app-wrapper {
  max-width: 900px;
  margin: 0 auto;
  padding: 10px;
}

@media (max-width: 768px) {
  .app-wrapper {
    padding: 0;
  }
}
</style>