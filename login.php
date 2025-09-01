<?php
session_start();

$_SESSION['autorizado'] = false;


$msg = "";

$email = "";
$password = "";




if (isset($_POST['email']) && isset($_POST['password'])) {


  if ($_POST['email'] == "") {
    $msg.= "Debes ingresar un email <br>";
  } else if ($_POST['password'] == "") {
    $msg.= "Debes ingresar una contraseña <br> ";
  } else {
    $email = strip_tags($_POST['email']);
    $password = sha1(strip_tags($_POST['password']));

    $mysqli = mysqli_connect("localhost", "root", "", "phptube");

    if ($mysqli == false) {
      echo "no se pudo conectar con BD";
      die();
    }

    $resultado = $mysqli->query("SELECT * FROM usuarios WHERE usuarios_email ='" . $email . "' AND usuarios_password = '" . $password . "' ");
    $usuarios = $resultado->fetch_all(MYSQLI_ASSOC);

    $_SESSION['usuarios_id'] = $usuarios[0]['usuarios_id'];
    $_SESSION['usuarios_email'] = $usuarios[0]['usuarios_email'];
    $_SESSION['usuarios_ultimo_login'] = $usuarios[0]['usuarios_ultimo_login'];
    
    $cantidad = count($usuarios);

    if ($cantidad == 1) {

      $hoy = date("Y-m-d H:i:s");

      
    $resultado = $mysqli->query("UPDATE usuarios SET usuarios_ultimo_login = '" .$hoy. "' WHERE usuarios_email = '" . $email . "' ");

    $msg.="todo bien <br>";
    $_SESSION['autorizado']= true;
    echo '<meta http-equiv="refresh" content="1; url=principal.php">';
    }else {
      $msg.="Acceso denegado <br>";
    }
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Iniciar sesión</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="plugins/iCheck/square/blue.css">

  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition login-page">
  <div class="login-box">
    <div class="login-logo">
      <a href="login.php"><img style="width:200px;" src="imgs/logo.png" alt=""></a>
    </div>

    <div class="login-box-body">
      <p class="login-box-msg">Inicia sesión</p>



      <form action="login.php" method="post">
        <div class="form-group has-feedback">
          <input name="email" type="email" class="form-control" placeholder="Correo electrónico" value="<?php echo $email; ?>">
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input name="password" type="password" class="form-control" placeholder="Contraseña">
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>
        <div class="row">
          <div class="col-xs-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat">Ingresar</button>
          </div>
        </div>
      </form>

      <div style="color:red;"><?php echo $msg; ?></div>

      <a href="#">Olvidé mi contraseña</a><br>
      <a href="register.php" class="text-center">Registrar una nueva cuenta</a>
    </div>
  </div>

  <script src="bower_components/jquery/dist/jquery.min.js"></script>
  <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="plugins/iCheck/icheck.min.js"></script>
  <script>
    $(function() {
      $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%'
      });
    });
  </script>
</body>

</html>