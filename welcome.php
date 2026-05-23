<?php
// Comprovem que l'usuari ha iniciat sessió
session_start();
if (!isset($_SESSION['autenticat']) || !$_SESSION['autenticat']) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Autenticació correcta - WebNom</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .welcome-box {
      background: white;
      border-radius: 12px;
      padding: 40px;
      text-align: center;
      box-shadow: 0 8px 32px rgba(0,0,0,0.3);
    }

    /* Icona de check verd */
    .ok-icon {
      width: 70px;
      height: 70px;
      background: #d4edda;
      color: #27ae60;
      border-radius: 50%;
      font-size: 2.5rem;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 20px;
    }

    h2 { color: #1a1a2e; margin-bottom: 10px; }
    p  { color: #555;    margin-bottom: 24px;  }

    /* Botó tornar al login */
    .btn-tornar {
      display: block;
      width: 100%;
      padding: 13px;
      background: #4361ee;
      color: white;
      border-radius: 8px;
      font-size: 1rem;
      font-weight: 600;
      text-align: center;
      text-decoration: none;
      transition: background 0.2s;
    }
    .btn-tornar:hover { background: #3451d1; }
  </style>
</head>
<body>
  <div class="container">
    <div class="welcome-box">

      <!-- Icona d'èxit -->
      <div class="ok-icon">✓</div>

      <h2>Autenticació correcta</h2>
      <p>Conexio correcta al portal WebLiz.</p>

      <!-- Botó per tornar al login -->
      <a href="logout.php" class="btn-tornar">Tornar al login</a>

    </div>
  </div>
</body>
</html>
