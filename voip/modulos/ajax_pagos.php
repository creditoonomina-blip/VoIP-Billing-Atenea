<?php
$this->logeado(true);


	if ( $this->isUser(1,2) ) {
		
		$sql = "SELECT estado as 'Estado', CONCAT(FORMAT(balance_pago.saldo,2),' $') as 'Monto de Recarga', CONCAT(FORMAT(balance_pago.credito,2),' $') as 'Recargas a credito', CONCAT(FORMAT(balance_pago.pagos,2),' $') as 'Pagos Realizados', balance_pago.fecha as 'Fecha transacción', usuarios.nombre as 'Cliente', balance_pago.id as 'Opción' FROM balance_pago,usuarios WHERE balance_pago.iduser = usuarios.id AND estado='0' AND balance_pago.credito > 0 AND usuarios.superior = '{$this->sessionGet('id')}'";

		if ($this->mysqlExist($sql)) {

			echo "1";

		}else{

			echo "0";
		}

	}else{

		echo "0";

	}

die();

?>

