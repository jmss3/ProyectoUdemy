<?php
session_start();

$autorizado =$_SESSION['autorizado'];

if ($autorizado==false){
  echo "Acceso denegado<br>";
  echo '<meta http-equiv="refresh" content="0; url=login.php">';
  die();
}



require_once('funciones.php');

obtener_imagen_usuario();

$msg="";
$msg2="";


if ($_FILES){

  $archivo = $_FILES;
  $msg = graba_imagen($archivo);
}

if (isset($_POST['nueva_password']) && isset($_POST['nueva_password_repite']) && isset($_POST['current_password'])){

  $current_password = strip_tags($_POST['current_password']);
  $password = strip_tags($_POST['nueva_password']);
  $repite_password = strip_tags($_POST['nueva_password_repite']);

  // Verificar contraseña actual
  $current_password_hashed = sha1($current_password);
  $consulta = "SELECT usuarios_password FROM usuarios WHERE usuarios_id = '" . $_SESSION['usuarios_id'] . "'";
  $resultado = $mysqli->query($consulta);
  $fila = $resultado->fetch_assoc();
  
  if($current_password_hashed != $fila['usuarios_password']){
    $msg2 .= "La contraseña actual es incorrecta. <br>";
  }else if($password != $repite_password){
    $msg2 .= "Las contraseñas no coinciden. <br>";
  }else if (strlen($password) < 8){
    $msg2 .= "La contraseña debe tener al menos 8 caracteres. <br>";
  }else{
    $password = sha1($password);
    $mysqli->query("UPDATE usuarios SET usuarios_password = '" . $password . "' WHERE usuarios_id = '" . $_SESSION['usuarios_id'] . "'");
    $msg2 .= "La contraseña se ha actualizado correctamente. <br>";
  }
}

?>


<!DOCTYPE html>

<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Inicio</title>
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
    <header class="main-header">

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
                <li class="footer"><a href="principal.php">Ver todos los videos</a></li>
              </ul>
            </li>
            <!-- Menú de Usuario -->
            <li class="dropdown user user-menu">
              <!-- Botón de Menú -->
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <!-- Imagen de usuario en navbar-->
                <img src="<?php echo obtener_imagen_usuario();?>" class="user-image" alt="Imagen de Usuario">
                <!-- hidden-xs oculta el nombre en dispositivos pequeños -->
                <span class="hidden-xs"><?php echo $_SESSION['usuarios_email']; ?></span>
              </a>
              <ul class="dropdown-menu">
                <!-- Imagen de usuario en menú -->
                <li class="user-header">
                  <img src="<?php echo obtener_imagen_usuario();?>" class="img-circle" alt="Imagen de Usuario">

                  <p>
                  <?php  echo $_SESSION['usuarios_email']; ?>
                    <small><?php echo "último acceso: ". $_SESSION['usuarios_ultimo_login']; ?></small>
                  </p>
                </li>
                <!-- Cuerpo del Menú -->
                <li class="user-body">
                  <div class="row">
                    <div class="col-xs-4 text-center">
                      <a href="#">Seguidores</a>
                    </div>
                    <div class="col-xs-4 text-center">
                      <a href="#">Ventas</a>
                    </div>
                    <div class="col-xs-4 text-center">
                      <a href="#">Amigos</a>
                    </div>
                  </div>
                  <!-- /.row -->
                </li>
                <!-- Pie de Menú-->
                <li class="user-footer">
                  <div class="pull-left">
                    <a href="#" class="btn btn-default btn-flat">Perfil</a>
                  </div>
                  <div class="pull-right">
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
            <img src="<?php echo obtener_imagen_usuario();?>" class="img-circle" alt="Imagen de Usuario">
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

        <!-- formulario de búsqueda (Opcional) -->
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
          <li><a href="principal.php"><i class="fa fa-search"></i> <span>Descubrir</span></a></li>
        

          <li class="active"><a href="configuracion.php"><i class="fa fa-cog"></i> <span>Configuración</span></a></li>

          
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
          <div class="col-md-6">
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Cambiar contraseña</h3>
              </div>
              <!-- /.box-header -->
              <!-- form start -->
              <form action="configuracion.php" method="POST" role="form">
                <div class="box-body">
                  <div class="form-group">
                    <label for="currentPassword">Contraseña actual</label>
                    <input type="password" class="form-control" id="currentPassword" name="current_password" placeholder="Ingresa tu contraseña actual">
                  </div>
                  <div class="form-group">
                    <label for="newPassword">Nueva contraseña</label>
                    <input type="password" class="form-control" id="newPassword" name="nueva_password" placeholder="Ingresa tu nueva contraseña">
                  </div>
                  <div class="form-group">
                    <label for="confirmPassword">Confirmar nueva contraseña</label>
                    <input type="password" class="form-control" id="confirmPassword" name="nueva_password_repite" placeholder="Confirma tu nueva contraseña">
                  </div>
                </div>
                <div style="color:red;"><?php echo $msg2; ?></div>
                <!-- /.box-body -->
                <div class="box-footer">
                  <button type="submit" class="btn btn-primary">Actualizar contraseña</button>
                </div>
              </form>
            </div>
            <!-- /.box -->
          </div>



          <div class="col-md-6">
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Subir foto de perfil</h3>
              </div>
              <!-- /.box-header -->
              <!-- form start -->
              <form action="configuracion.php" method="post" enctype="multipart/form-data">
                <div class="box-body">
                  <div class="form-group">
                    <label for="exampleInputFile">Imagen</label>
                    <br>
                    <div class="input-group">
                      <div class="custom-file">
                        <input name="archivo" type="file" class="custom-file-input" id="exampleInputFile">
                        
                        <br>
                        <label class="custom-file-label" for="exampleInputFile">Elije un archivo .jpg, .png, .jpeg.</label>
                      </div>
                      <div style="color:red;"><?php
                      if($msg!=""){
                        echo $msg;} ?></div>
                      
                    </div>
                  </div>
                </div>
                <!-- /.box-body -->
                <div class="box-footer">
                  <button type="submit" class="btn btn-primary">Enviar</button>
                </div>
              </form>
            </div>
            <!-- /.box -->
          </div>




          
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </section>
      <!-- /.contenido -->
    </div>
    <!-- /.contenedor-de-contenido -->

    <!-- Pie de página principal -->
    <footer class="main-footer">
      <!-- A la derecha -->
      <!-- Por defecto a la izquierda -->
      <strong>Copyright &copy; 2025</strong>  Todos los derechos reservados.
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