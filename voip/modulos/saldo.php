<?php
/**
 * Created by PhpStorm.
 * User: gianfrancogiordano
 * Date: 3/09/16
 * Time: 9:24 AM
 */

$this->Vista("null");
$saldo = $this->GetData("Select 0,balance FROM usuarios WHERE id='".$this->sessionGet('id')."'")[0];

echo number_format($saldo,2,',','.') . "$";
?>