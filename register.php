<?php
$msg = "";

$email = "";
$password = "";
$repite_password = "";

if (isset($_POST['email']) && isset($_POST['password']) && isset($_POST['repite_password']) && isset($_POST['de_acuerdo'])) {

  if ($_POST['email'] == "") {
    $msg .= "<br> Debes ingresar un email <br>";
  }
  if ($_POST['password'] == "") {
    $msg .= "Debes ingresar una contraseña <br>";
  }
  if ($_POST['repite_password'] == "") {
    $msg .= "Debes repetir la contraseña <br>";
  }


  $email = strip_tags($_POST['email']);
  $password = strip_tags($_POST['password']);
  $repite_password = strip_tags($_POST['repite_password']);

  if ($password != $repite_password) {
    $msg .= "La contraseña no coinciden";
  } else if (strlen($password) < 8) {
    $msg .= "La contraseña debe de tener almenos 8 caracteres";
  } else {

    $mysqli = mysqli_connect("localhost", "root", "", "phptube");

    if ($mysqli == false) {
      echo "no se pudo conectar con BD";
      die();
    }
    $ip = $_SERVER['REMOTE_ADDR'];

    // Usar consultas preparadas para evitar inyección SQL
    $stmt = $mysqli->prepare("SELECT * FROM usuarios WHERE usuarios_email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);

    $cantidad = count($usuarios);

    if ($cantidad == 0) {
      $password = sha1($password);
      
      // Consulta preparada para INSERT
      $stmt = $mysqli->prepare("INSERT INTO usuarios (usuarios_email, usuarios_password, usuarios_ip) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $email, $password, $ip);
      $stmt->execute();
      
      $msg .= "Usuario creado correctamente. Serás redirigido al login en 3 segundos <br>";
      header("refresh:3;url=login.php");
    } else {
      $msg .= "El email ya existe <br>";
    }
  }
}




?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Registro</title>
  <!-- Indica al navegador que sea responsivo al ancho de pantalla -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/iCheck/square/blue.css">

  <!-- Soporte para HTML5 y media queries en IE8 -->
  <!-- ADVERTENCIA: Respond.js no funciona si se ve la página via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition register-page">
  <div class="register-box">
    <div class="register-logo">
      <img style="width:200px;" src="imgs/logo.png" alt="">
    </div>

    <div class="register-box-body">
      <p class="login-box-msg">Registrar un nuevo usuario</p>

      <form action="register.php" method="post">

        <div class="form-group has-feedback">
          <input name="email" type="email" class="form-control" placeholder="Correo electrónico" value="<?php echo $email;?>">
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input name="password" type="password" class="form-control" placeholder="Contraseña">
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input name="repite_password" type="password" class="form-control" placeholder="Repetir contraseña">
          <span class="glyphicon glyphicon-log-in form-control-feedback"></span>
        </div>
        <div class="row">
          <div class="col-xs-8">
            <div class="checkbox icheck">
              <label>
                <input name="de_acuerdo" type="checkbox" required> Acepto los T y C
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-xs-4">
            <button type="submit" class="btn btn-primary btn-block btn-flat">Registrar</button>
          </div>


          <!-- /.col -->
        </div>
        <div style="color:red;"> <?php echo $msg; ?></div>
      </form>

      <a href="login.php" class="text-center">Tengo una cuenta</a>
    </div>
    <!-- /.form-box -->
  </div>
  <!-- /.register-box -->

  <!-- jQuery 3 -->
  <script src="bower_components/jquery/dist/jquery.min.js"></script>
  <!-- Bootstrap 3.3.7 -->
  <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <!-- iCheck -->
  <script src="plugins/iCheck/icheck.min.js"></script>
  <script>
    $(function() {
      $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%' /* opcional */
      });
    });
  </script>
</body>

</html>