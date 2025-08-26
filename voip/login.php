<?php 

// USAR PROTOCOLO HTTPS O HTTP
define('FORCE_PROTOCOL',true);
define('PROTOCOL',"https");


define("URL",PROTOCOL."://atenea.somosclick.com/voip/login.php");

// Forzar HTTPS en PHP.
if(FORCE_PROTOCOL){
    if(PROTOCOL == "https" && !((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443)){header("location:".URL);}
    elseif(PROTOCOL == "http" && ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || $_SERVER['SERVER_PORT'] == 443)){header("location:".URL);}
}



session_name( 'switch' );session_start();?><!DOCTYPE html>
<html>
<head lang="en">
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>Atenea Voip | Iniciar sesion</title>


<!--

	<link href="img/favicon.144x144.png" rel="apple-touch-icon" type="image/png" sizes="144x144">
	<link href="img/favicon.114x114.png" rel="apple-touch-icon" type="image/png" sizes="114x114">
	<link href="img/favicon.72x72.png" rel="apple-touch-icon" type="image/png" sizes="72x72">
	<link href="img/favicon.57x57.png" rel="apple-touch-icon" type="image/png">
	<link href="img/favicon.ico" rel="shortcut icon">
    
-->

    <link rel="icon" type="image/png" href="images/favicon_click.png" />

<link rel="stylesheet" href="css/separate/pages/login.min.css">
    <link rel="stylesheet" href="css/lib/font-awesome/font-awesome.min.css">
    <link rel="stylesheet" href="css/lib/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<style>
    body
    {
        background: url(images/bg/1_clean.png) no-repeat center center fixed;
        -webkit-background-size: cover;
        -moz-background-size: cover;
        -o-background-size: cover;
        background-size: cover;
    }
</style>

<body>

    <div class="page-center">
        <div class="page-center-in">
            <div class="container-fluid">
                <form action="controlador.php?login" method="POST" class="sign-box">
                    <div class="text-center">

                    <?php 
                    $nomLogo=$_SERVER["HTTP_HOST"];
                    $dirlogo="images/avatar/".$nomLogo.".png";
                    ?>
                    
                    <img width="100%" class="img-rounded" src="<?php echo $dirlogo; ?>" alt="<?php echo $nomLogo?>"/>
                    </div><br>
                    <header class="sign-title">Bienvenidos</header>
                   <div align="center" id="mgs">
                        
<?php 
                            if(isset($_SESSION['mensaje'])){
                                echo $_SESSION['mensaje'];
                                unset($_SESSION['mensaje']);
                            }elseif(isset($_GET['logout']) && $_GET['logout'] == 'success'){
                                echo '<label class="label label-success">Sesion finalizada correctamente.</label><br><br>';
                            }
?>
                   </div>

                    <div class="form-group">
                        <input type="text" class="form-control" name="user" placeholder="Usuario"/>
                    </div>
                    <div class="form-group">
                        <input type="password" name="pass" class="form-control" placeholder="Clave"/>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-sign-in" aria-hidden="true"></i> Entrar</button>
                   
                </form>
            </div>
        </div>
    </div><!--.page-center-->


<script src="js/lib/jquery/jquery.min.js"></script>
<script src="js/lib/tether/tether.min.js"></script>
<script src="js/lib/bootstrap/bootstrap.min.js"></script>
<script src="js/plugins.js"></script>
    <script type="text/javascript" src="js/lib/match-height/jquery.matchHeight.min.js"></script>
    <script>
        $(function() {
            $('.page-center').matchHeight({
                target: $('html')
            });

            $(window).resize(function(){
                setTimeout(function(){
                    $('.page-center').matchHeight({ remove: true });
                    $('.page-center').matchHeight({
                        target: $('html')
                    });
                },100);
            });

            setTimeout(function(){
                $("#mgs").hide("slow");
            },4000);
        });
    </script>
<script src="js/app.js"></script>
</body>
</html>  
