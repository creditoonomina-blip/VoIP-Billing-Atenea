<?php
/**
 * Created by PhpStorm.
 * User: gianfrancogiordano
 * Date: 12/08/16
 * Time: 11:27 AM
 */


if($this->logeado(false)) {

    $u=$_POST['usuario'];

    $user = $this->getData("SELECT 'user',usuario FROM `usuarios` WHERE usuario='".$u."'");

    if(count($user)>0){
        echo 'Usuario si existe';
    }
    else{
        echo 'Usuario no existe';
    }

}
?>