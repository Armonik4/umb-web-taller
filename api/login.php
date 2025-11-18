<?php
session_start(); // inicia o reanuda la sesión

if (isset($_POST['usuario'])) {
  $_SESSION["usuario"] = $_POST['usuario'];
  echo "Sesión iniciada para " . htmlspecialchars($_SESSION["usuario"], ENT_QUOTES, 'UTF-8');
}
// Para cerrar sesión: session_destroy();