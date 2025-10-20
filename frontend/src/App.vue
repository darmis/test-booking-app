<template>
  <div id="app">
    <header class="header">
      <nav class="navbar">
        <div class="container">
          <div class="navbar-brand">
            <router-link to="/" class="logo">
              📅 Booking App
            </router-link>
          </div>
          <div class="navbar-menu">
            <router-link to="/" class="nav-link">Book Appointment</router-link>
            <router-link to="/admin" class="nav-link">Admin</router-link>
            <router-link to="/test" class="nav-link">Test Booking</router-link>
          </div>
        </div>
      </nav>
    </header>

    <main class="main">
      <router-view />
    </main>

    <footer class="footer">
      <div class="container">
        <p>&copy; 2024 Booking App. Built with Vue.js & Laravel.</p>
      </div>
    </footer>
  </div>
</template>

<script setup>
// App component logic can go here if needed
</script>

<style scoped>
.header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.navbar {
  padding: 1rem 0;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 1rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.logo {
  font-size: 1.5rem;
  font-weight: bold;
  color: white;
  text-decoration: none;
}

.navbar-menu {
  display: flex;
  gap: 2rem;
}

.nav-link {
  color: white;
  text-decoration: none;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  transition: background-color 0.3s;
}

.nav-link:hover,
.nav-link.router-link-active {
  background-color: rgba(255, 255, 255, 0.2);
}

.main {
  min-height: calc(100vh - 120px);
  padding: 2rem 0;
}

.footer {
  background-color: #f8f9fa;
  padding: 1rem 0;
  text-align: center;
  color: #6c757d;
  border-top: 1px solid #e9ecef;
}

@media (max-width: 768px) {
  .container {
    flex-direction: column;
    gap: 1rem;
  }
  
  .navbar-menu {
    gap: 1rem;
  }
}
</style>



