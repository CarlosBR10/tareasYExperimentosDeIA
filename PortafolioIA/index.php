<?php
// index.php - Portafolio pixelado (editable placeholders)
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Portafolio Pixelado</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Pixel font -->
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

  <!-- Custom CSS -->
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header -->
  <header class="site-header py-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
      <h1 class="brand m-0">Carlos Iván Bonilla Sosa</h1>
      <nav class="nav">
        <a class="nav-link btn btn-outline-light mx-1" href="#inicio">Inicio</a>
        <a class="nav-link btn btn-outline-light mx-1" href="#proyectos">Portafolio</a>
        <a class="nav-link btn btn-outline-light mx-1" href="#informacion">Información</a>
        <a class="nav-link btn btn-outline-light mx-1" href="#redes">Redes</a>
      </nav>
    </div>
  </header>

  <!-- Main -->
  <main id="inicio" class="container-fluid main-area py-5">
    <div class="container">

      <!-- Hero / Perfil breve -->
      <section id="perfil" class="section card pixel-card mb-5 p-4">
        <h2 class="section-title">Hola, me llamo <span >Carlos Iván Bonilla Sosa</span></h2>
        <h3 class="subtitle">Mi perfil profesional</h3>
        <p class="perfil-text">Tecnólogo en Informática con experiencia laboral como desarrollador Front-end en la Dirección Nacional del Derecho de Autor como
            practicante, brindando soporte en técnico de baja complejidad. Con conocimientos en Python para el desarrollo de aplicaciones web de
            entrada y salida de datos, así como en páginas web utilizando HTML, CSS y JavaScript. Además, cuenta con experiencia en
            mantenimiento de bases de datos con MySQL, asistencia de cámara y edición de videos. Y por último, desarrollando estudios en
            Producción y dirección de medios audiovisuales.
        </p>

        <img text-align="center" src="./img/WhatsApp Image 2025-04-12 at 11.39.31 PM (1).jpeg" alt="">

      </section>

      <!-- Proyectos / Portafolio -->
      <section id="proyectos" class="section card pixel-card mb-5 p-4">
        <h2 class="section-title">Proyectos Personales</h2>
        <div class="table-responsive">
          <table id="tablaPortafolio" class="table table-bordered text-center align-middle pixel-table">
            <thead class="table-head">
              <tr>
                <th>Vistazo</th>
                <th>Título</th>
                <th>Año</th>
                <th>Link</th>
                <?php
                ?>
              </tr>
            </thead>
            <tbody>
              <!-- Evitar colocar información en la tabla.
                   Para agregar un proyecto, inserta una fila así:
                   <tr><td>Mi Proyecto</td><td>2025</td><td><a href="https://...">Enlace</a></td></tr>
              -->
            </tbody>
          </table>
        </div>
      </section>

      <!-- Herramientas Usadas -->
      <section id="herramientas" class="section card pixel-card mb-5 p-4">
        <h2 class="section-title">Herramientas Usadas</h2>
        <div class="tools">
          <span class="tool">Python <img src="" alt=""></span>
          <span class="tool">PHP</span>
          <span class="tool">MySQL</span>
          <span class="tool">Prompt Engineer</span>
        </div>
      </section>

      <!-- Placeholder text section -->
      <section id="informacion" class="section card pixel-card mb-5 p-4">
        <h2 class="section-title">Información</h2>
        <p class="lead">[Colocar texto]</p>
      </section>

    </div>
  </main>
<section id="redes">
  <!-- Footer -->
  <footer class="site-footer py-3">
    <div class="container text-center">
      <div class="socials mb-2">
        <a href="[LINK RED 1]" class="social">[Red 1]</a>
        <a href="[LINK RED 2]" class="social">[Red 2]</a>
        <a href="[LINK RED 3]" class="social">[Red 3]</a>
      </div>
      <small class="footer-info">Bogotá, <?php echo date('Y'); ?> RSentai56@gmail.com</small>
    </div>
  </footer>
</section>
  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js"></script>
</body>
</html>
