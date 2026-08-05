<template>
  <div class="app-wrapper">
    <router-view v-slot="{ Component }">
      <component :is="Component" @alternar-tema="alternarTema" />
    </router-view>
  </div>
</template>

<script>
export default {
  name: 'App',

  methods: {
    alternarTema() {
      const oscuro = document.body.classList.toggle('tema-oscuro')
      localStorage.setItem('tema', oscuro ? 'oscuro' : 'claro')
    }
  },

  mounted() {
    if (localStorage.getItem('tema') === 'oscuro') {
      document.body.classList.add('tema-oscuro')
    }
  }
}
</script>

<style scoped>
.app-wrapper {
  margin: 0 auto;
  padding: 10px;
}

@media (max-width: 768px) {
  .app-wrapper {
    padding: 0;
  }
}
</style>