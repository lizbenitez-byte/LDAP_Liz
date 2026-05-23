<!DOCTYPE html>
<html lang="ca">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WebLiz - Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>

  <div class="container">
    <div class="login-box">

      <!-- Logo / títol del portal -->
      <h1>WebLiz</h1>
      <p class="subtitle">Accés al portal webLiz</p>

      <!-- Formulari de login -->
      <form action="login.php" method="POST">

        <div class="input-group">
          <label for="usuari">Usuari</label>
          <input type="text" id="username" name="username">
        </div>

        <div class="input-group">
          <label for="password">Contrasenya</label>
          <input type="password" id="password" name="password">
        </div>

        <!-- Missatge d'error (visible si ve de login.php amb error) -->
        <?php if (isset($_GET['error'])): ?>
          <div class="error-msg">
            Usuari o contrasenya incorrectes. Torna-ho a intentar.
          </div>
        <?php endif; ?>

        <button type="submit">Entrar</button>

      </form>
     </div>
    <script>
    const passInput = document.getElementById('password');
    const wrapper = passInput.parentElement;

    const toggleBtn = document.createElement('button');
    toggleBtn.type = 'button';
    toggleBtn.textContent = 'Mostrar';
    toggleBtn.className = 'toggle-pass';

    toggleBtn.addEventListener('click', () => {
      if (passInput.type === 'password') {
        passInput.type = 'text';
        toggleBtn.textContent = 'Amagar';
      } else {
        passInput.type = 'password';
        toggleBtn.textContent = 'Mostrar';
      }
    });

    wrapper.appendChild(toggleBtn);
   </script>
  </div>
 </body>
</html>
