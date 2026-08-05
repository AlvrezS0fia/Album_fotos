<template>
  <div class="not-found">
    <div class="not-found-content">
      <svg class="icono-error" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10"/>
        <line x1="12" y1="8" x2="12" y2="12"/>
        <line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <h1>404</h1>
      <h2>Página no encontrada</h2>
      <p>La página que buscas no existe o ha sido movida.</p>
      <router-link to="/" class="btn-volver">
        <svg class="icon" viewBox="0 0 24 24">
          <polyline points="15 18 9 12 15 6"/>
        </svg>
        Volver al inicio
      </router-link>
    </div>
  </div>
</template>

<script>
export default {
  name: 'NotFound'
}
</script>

<style scoped>
.not-found {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #f5f0ff 0%, #ede4ff 50%, #dcc8f8 100%);
  padding: 20px;
}

.not-found-content {
  text-align: center;
  max-width: 400px;
  width: 100%;
}

.icono-error {
  width: 64px;
  height: 64px;
  stroke: var(--violet-600);
  margin-bottom: 16px;
}

.not-found-content h1 {
  font-size: 72px;
  font-weight: 900;
  color: var(--violet-600);
  line-height: 1;
  margin-bottom: 8px;
}

.not-found-content h2 {
  font-size: 24px;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 8px;
}

.not-found-content p {
  font-size: 16px;
  color: var(--text-muted);
  margin-bottom: 24px;
}

.btn-volver {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  background: linear-gradient(135deg, var(--violet-600), var(--violet-800));
  color: white;
  border: none;
  border-radius: var(--radius);
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition);
  text-decoration: none;
  font-family: 'Quicksand', sans-serif;
}

.btn-volver:hover {
  transform: scale(1.02);
  box-shadow: 0 4px 16px rgba(124, 58, 237, 0.3);
}

.btn-volver .icon {
  width: 18px;
  height: 18px;
  stroke: white;
}
</style>