<?php
session_start();

$autorizado = $_SESSION['autorizado'];

if ($autorizado == false) {
  echo "Acceso denegado<br>";
  echo '<meta http-equiv="refresh" content="0; url=login.php">';
  die();
}

require_once('funciones.php');

obtener_imagen_usuario();

if ($_FILES) {

  $archivo = $_FILES;
  $msg = graba_video($archivo);
}

$msg = "";
?>


<!DOCTYPE html>

<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Inicio</title>

  <!-- Otros estilos y scripts -->
  <!-- Indica al navegador que sea responsivo -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- Estilo del tema -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">

  <link rel="stylesheet" href="dist/css/skins/skin-blue.min.css">


  <!-- Google Font -->
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">

    <!-- Cabecera Principal -->
    <header class="main-header" style="background-color: #222d32;">

      <!-- Logo -->
      <a href="login.php" class="logo">
        <img style="width:80px;" src="imgs/logo.png" alt="">

      </a>

      <!-- Barra de Navegación -->
      <nav class="navbar navbar-static-top" role="navigation">
        <!-- Botón para alternar sidebar-->
        <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
          <span class="sr-only">Alternar navegación</span>
        </a>
        <!-- Menú Derecho de Navegación -->
        <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <!-- Menú de Subir Video -->
            <li class="dropdown tasks-menu">
              <!-- Botón de Menú -->
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-arrow-up" style="font-size: 10px;"></i>
                <span class="label label-primary">Subir</span>
              </a>
              <ul class="dropdown-menu" style="width: 320px; padding: 10px;">
                <li>
                  <div class="box box-primary" style="width: 100%; margin: 0;">
                    <div class="box-header with-border">
                      <h3 class="box-title" style="font-size: 16px;">Subir video</h3>
                    </div>
                    <form action="principal.php" method="post" enctype="multipart/form-data">
                      <div class="box-body" style="padding: 10px;">
                        <div class="form-group" style="margin-bottom: 10px;">
                          <label for="videoInput">Video</label>
                          <div class="input-group" style="width: 100%;">
                            <div class="custom-file">
                              <input name="archivo" type="file" class="custom-file-input" id="videoInput" accept=".mp4" style="width: 100%;" required>
                              <label class="custom-file-label" for="videoInput" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Elije un archivo .mp4 (máx. 100MB)</label>
                            </div>
                          </div>
                          <div style="color:red; font-size: 12px; margin-top: 5px;">
                            <?php
                            if (isset($msg) && $msg != "") {
                              echo $msg;
                            }
                            ?>
                          </div>
                        </div>
                      </div>
                      <div class="box-footer" style="padding: 10px;">
                        <button type="submit" class="btn btn-primary btn-block btn-sm" name="submit_video">Enviar</button>
                      </div>
                    </form>
                  </div>
                </li>
              </ul>
            </li>

            <!-- Menú de Tareas -->
            <li class="dropdown notifications-menu">
              <!-- Botón de Menú -->
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-bell-o"></i>
                <span class="label label-warning">3</span>
              </a>
              <ul class="dropdown-menu">
                <li class="header">Tienes 3 notificaciones de videos</li>
                <li>
                  <!-- Menú interno: contiene las notificaciones -->
                  <ul class="menu">
                    <li>
                      <a href="#">
                        <i class="fa fa-video-camera text-aqua"></i> Nuevo video subido por: juanss3@...
                      </a>
                    </li>
                    <li>
                      <a href="#">
                        <i class="fa fa-video-camera text-yellow"></i> Tu video fue visto 50 veces
                      </a>
                    </li>
                    <li>
                      <a href="#">
                        <i class="fa fa-video-camera text-green"></i> Video aprobado
                      </a>
                    </li>
                  </ul>
                </li>
                <li class="footer"><a href="#">Ver todos los videos</a></li>
              </ul>
            </li>
            <!-- Menú de Usuario -->
            <li class="dropdown user user-menu">
              <!-- Botón de Menú -->
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <!-- Imagen de usuario en navbar-->
                <img src="<?php echo obtener_imagen_usuario(); ?>" class="user-image" alt="Imagen de Usuario">
                <!-- hidden-xs oculta el nombre en dispositivos pequeños -->
                <span class="hidden-xs"><?php echo $_SESSION['usuarios_email']; ?></span>
              </a>
              <ul class="dropdown-menu">
                <!-- Imagen de usuario en menú -->
                <li class="user-header">
                  <img src="<?php echo obtener_imagen_usuario(); ?>" class="img-circle" alt="Imagen de Usuario">

                  <p>
                    <?php echo $_SESSION['usuarios_email']; ?>
                    <small><?php echo "último acceso: " . $_SESSION['usuarios_ultimo_login']; ?></small>
                  </p>
                </li>
                <!-- Pie de Menú-->
                <li class="user-footer">
                  <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px;">
                    <strong style="margin: 0;">215 seguidores</strong>
                    <a href="login.php" class="btn btn-default btn-flat">Cerrar sesión</a>
                  </div>
                </li>
              </ul>
            </li>

          </ul>
        </div>
      </nav>
    </header>
    <!-- Columna izquierda. Contiene el logo y sidebar -->
    <aside class="main-sidebar">

      <!-- sidebar: el estilo se encuentra en sidebar.less -->
      <section class="sidebar">

        <!-- Panel de usuario (opcional) -->
        <div class="user-panel">
          <div class="pull-left image">
            <img src="<?php echo obtener_imagen_usuario(); ?>" class="img-circle" alt="Imagen de Usuario">
          </div>
          <div class="pull-left info">
            <p><?php echo $_SESSION['usuarios_email']; ?></p>
            <!-- Estado -->
            <a href="#" id="status-toggle" onclick="cambiarEstado()">
                <i class="fa fa-circle text-success" id="status-icon"></i> 
                <span class="status-text" id="status-text">En línea</span>
            </a>
            <script>
                const estados = [
                    {text: "En línea", icon: "text-success"},
                    {text: "Ausente", icon: "text-warning"}, 
                    {text: "Ocupado", icon: "text-danger"},
                    {text: "Desconectado", icon: "text-muted"}
                ];
                
                let estadoActual = localStorage.getItem('estadoUsuario') || 0;

                window.onload = function() {
                    document.getElementById('status-icon').className = `fa fa-circle ${estados[estadoActual].icon}`;
                    document.getElementById('status-text').textContent = estados[estadoActual].text;
                };

                function cambiarEstado() {
                    estadoActual = (estadoActual + 1) % estados.length;
                    document.getElementById('status-icon').className = `fa fa-circle ${estados[estadoActual].icon}`;
                    document.getElementById('status-text').textContent = estados[estadoActual].text;
                    localStorage.setItem('estadoUsuario', estadoActual);
                }
            </script>
          </div>
        </div>

        <!-- Lista desplegable de usuarios -->
        <div class="sidebar-users" style="width: 100%;">
            <div class="dropdown" style="width: 100%;">
                <button class="btn btn-default dropdown-toggle rounded" type="button" id="dropdownUsuarios" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" style="width: 100%; text-align: left; border-radius: 20px;">
                    Ver todos los usuarios
                    <span class="caret"></span>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownUsuarios" style="width: 100%;">
                    <?php
                    $mysqli = $GLOBALS['mysqli'];
                    $query = "SELECT usuarios_id, usuarios_email, usuarios_imagen FROM usuarios ORDER BY usuarios_email ASC";
                    $result = $mysqli->query($query);
                    
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo '<li style="padding: 10px; display: flex; align-items: center;">';
                            echo '<img src="'.$row['usuarios_imagen'].'" class="img-circle" style="width: 30px; height: 30px; margin-right: 10px;" alt="Imagen de usuario">';
                            echo '<span>'.$row['usuarios_email'].'</span>';
                            echo '</li>';
                        }
                    } else {
                        echo '<li>No hay usuarios registrados</li>';
                    }
                    ?>
                </ul>
            </div>
        </div>
        <!-- /.formulario de búsqueda -->

        <!-- Menú Sidebar -->
        <ul class="sidebar-menu" data-widget="tree">
          <li class="header">MENÚ PRINCIPAL</li>
          <!-- Opcionalmente, puedes agregar iconos a los enlaces -->
          <li class="active"><a href="principal.php"><i class="fa fa-search"></i> <span>Descubrir</span></a></li>

          <!-- <li><a href="siguiendo.php"><i class="fa fa-mail-forward"></i> <span>Siguendo</span></a></li> -->

          <li><a href="configuracion.php"><i class="fa fa-cog"></i> <span>Configuración</span></a></li>


        </ul>
        <!-- /.menú lateral -->
      </section>
      <!-- /.barra lateral -->
    </aside>

    <!-- Contenedor de contenido. Contiene el contenido de la página -->
    <div class="content-wrapper">
      <!-- Contenido principal -->
      <section class="content container-fluid">
        <div class="row">
          <div class="col-lg-12">
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Videos de la Comunidad</h3>
              </div>
              <div class="box-body">
                <div class="row">
                  <?php
                  $mysqli = $GLOBALS['mysqli'];
                  $query = "SELECT v.*, u.usuarios_email, u.usuarios_imagen FROM videos v 
                          JOIN usuarios u ON v.videos_usuario_id = u.usuarios_id 
                          ORDER BY v.videos_fecha DESC";
                  $result = $mysqli->query($query);

                  if ($result->num_rows > 0) {
                    $counter = 0;
                    while ($row = $result->fetch_assoc()) {
                      if ($counter % 3 == 0) {
                        echo '<div class="row">';
                      }
                      echo '<div class="col-md-4">';
                      echo '<div class="video-item" style="cursor:pointer;" onclick="abrirModal(\'' . $row['videos_url'] . '\', \'' . $row['usuarios_email'] . '\', \'' . $row['usuarios_imagen'] . '\', \'' . $row['videos_fecha'] . '\')">';
                      echo '<video width="100%" height="240" muted playsinline>';
                      echo '<source src="' . $row['videos_url'] . '" type="video/mp4">';
                      echo 'Tu navegador no soporta el elemento de video.';
                      echo '</video>';
                      echo '<div class="user-info" style="display: flex; justify-content: space-between; align-items: center; margin-top: 5px;">';
                      echo '<div style="display: flex; align-items: center;">';
                      echo '<img src="' . $row['usuarios_imagen'] . '" class="img-circle" width="30" height="30">';
                      echo '<span style="margin-left: 5px;">' . $row['usuarios_email'] . '</span>';
                      echo '</div>';
                      echo '<span class="text-muted small">' . date('d/m/Y', strtotime($row['videos_fecha'])) . '</span>';
                      echo '</div>';
                      echo '</div></div>';
                      if ($counter % 3 == 2 || $counter == $result->num_rows - 1) {
                        echo '</div>';
                      }
                      $counter++;
                    }
                  } else {
                    echo '<div class="col-md-12"><p>No hay videos disponibles en la comunidad.</p></div>';
                  }
                  ?>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Modal para reproducir video en grande -->
        <div class="modal fade" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="videoModalLabel">
            <div class="modal-backdrop" style="z-index: -1; background-color: transparent;" onclick="document.getElementById('modalVideo').pause(); $('#videoModal').modal('hide');"></div>
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document" style="z-index: 1050; background-color: transparent;">
              <div class="modal-content rounded" style="position: relative; z-index: 1051;">
                <!-- Enlace transparente que cubre todo el fondo -->

                <div class="modal-header bg-primary" style="padding: 10px; position: relative; z-index: 2;">
                  <div style="display: flex; width: 100%;">
                    <div style="flex: 1; text-align: left;">
                      <h4 class="modal-title text-white" id="videoModalLabel" style="font-size: 18px; margin: 0;">Reproduciendo Video</h4>
                    </div>
                    <div style="flex: 1; text-align: right;">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: red; opacity: 1; margin: 0; padding: 0; position: relative; z-index: 3;" onclick="document.getElementById('modalVideo').pause();">
                        <span aria-hidden="true" style="font-size: 24px;">&times;</span>
                      </button>
                    </div>
                  </div>
                </div>
                <div class="modal-body p-0" style="position: relative; z-index: 2;">
                  <video id="modalVideo" width="100%" controls autoplay class="rounded-bottom">
                    <source id="modalVideoSource" src="" type="video/mp4">
                    Tu navegador no soporta el elemento de video.
                  </video>
                  <div class="modal-user-info p-3 bg-light" style="display: flex; justify-content: space-between; align-items: center;">
                    <div style="display: flex; align-items: center;">
                      <img id="modalUserImage" src="" class="img-circle" width="50" height="50">
                      <span id="modalUserEmail" class="ml-3" style="margin-left: 15px;"></span>
                    </div>
                    <span id="modalVideoDate" class="text-muted small"></span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <script>
          function abrirModal(videoSrc, userEmail, userImage, videoDate) {
            // Resetear el modal antes de abrirlo
            var video = document.getElementById('modalVideo');
            if (video) {
              video.pause();
              video.currentTime = 0;
            }

            $('#videoModal').modal('show');

            // Configurar la fuente y reproducir solo después de que el modal esté visible
            $('#videoModal').on('shown.bs.modal', function() {
              var source = document.getElementById('modalVideoSource');
              source.setAttribute('src', videoSrc);
              video.load();

              // Manejar la reproducción con un catch para evitar errores
              video.play().catch(function(error) {
                console.log("Error al reproducir:", error);
              });

              // Mostrar información del usuario
              document.getElementById('modalUserImage').src = userImage;
              document.getElementById('modalUserEmail').textContent = userEmail;
              document.getElementById('modalVideoDate').textContent = 'Subido: ' + formatDate(videoDate);
            });
          }

          // Función para formatear la fecha
          function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('es-ES');
          }


        </script>
      </section>
      <!-- /.contenido -->
    </div>
    <!-- /.contenedor-de-contenido -->

    <!-- Pie de página principal -->
    <footer class="main-footer">
      <!-- A la derecha -->
      <!-- Por defecto a la izquierda -->
      <strong>Copyright &copy; 2025</strong> Todos los derechos reservados.
    </footer>

    <!-- Barra lateral de control -->
    <aside class="control-sidebar control-sidebar-dark">
      <!-- Crear las pestañas -->
      <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
        <li class="active"><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
        <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
      </ul>
      <!-- Contenido de pestañas -->
      <div class="tab-content">
        <!-- Contenido de pestaña Home -->
        <div class="tab-pane active" id="control-sidebar-home-tab">
          <h3 class="control-sidebar-heading">Actividad Reciente</h3>
          <ul class="control-sidebar-menu">
            <li>
              <a href="javascript:;">
                <i class="menu-icon fa fa-birthday-cake bg-red"></i>

                <div class="menu-info">
                  <h4 class="control-sidebar-subheading">Cumpleaños de Langdon</h4>

                  <p>Cumplirá 23 el 24 de abril</p>
                </div>
              </a>
            </li>
          </ul>
          <!-- /.menu-barra-lateral-control -->

          <h3 class="control-sidebar-heading">Progreso de Tareas</h3>
          <ul class="control-sidebar-menu">
            <li>
              <a href="javascript:;">
                <h4 class="control-sidebar-subheading">
                  Diseño de Plantilla Personalizada
                  <span class="pull-right-container">
                    <span class="label label-danger pull-right">70%</span>
                  </span>
                </h4>

                <div class="progress progress-xxs">
                  <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
                </div>
              </a>
            </li>
          </ul>
          <!-- /.menu-barra-lateral-control -->

        </div>
        <!-- /.pestaña -->
        <!-- Contenido de pestaña Stats -->
        <div class="tab-pane" id="control-sidebar-stats-tab">Contenido de Estadísticas</div>
        <!-- /.pestaña -->
        <!-- Contenido de pestaña Settings -->
        <div class="tab-pane" id="control-sidebar-settings-tab">
          <form method="post">
            <h3 class="control-sidebar-heading">Configuraciones Generales</h3>

            <div class="form-group">
              <label class="control-sidebar-subheading">
                Uso del panel de reportes
                <input type="checkbox" class="pull-right" checked>
              </label>

              <p>
                Alguna información sobre esta opción de configuración general
              </p>
            </div>
            <!-- /.grupo-de-formulario -->
          </form>
        </div>
        <!-- /.pestaña -->
      </div>
    </aside>
    <!-- /.barra-lateral-de-control -->
    <!-- Añadir el fondo de la barra lateral. Este div debe colocarse
  inmediatamente después de la barra lateral de control -->
    <div class="control-sidebar-bg"></div>
  </div>
  <!-- /.envoltorio -->

  <!-- SCRIPTS JS REQUERIDOS -->

  <!-- jQuery 3 -->
  <script src="bower_components/jquery/dist/jquery.min.js"></script>
  <!-- Bootstrap 3.3.7 -->
  <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <!-- AdminLTE App -->
  <script src="dist/js/adminlte.min.js"></script>

  <!-- Opcionalmente, puedes añadir los plugins Slimscroll y FastClick.
     Ambos plugins son recomendados para mejorar la
     experiencia de usuario. -->
</body>

</html>