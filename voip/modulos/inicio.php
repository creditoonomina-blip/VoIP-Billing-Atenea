<?php
// modulo inicio 

$this->logeado(true);

$this->Vista("inicio");



#===========================================
#		Indice de Cobro Vs Venta
#===========================================

$sql = "SELECT FORMAT(SUM(saldo), 2) as venta , FORMAT(sum(pagos), 2) as pagos, (sum(pagos) / sum(saldo)) as indice FROM balance_pago, usuarios WHERE tipo_servicio = 1 AND MONTH(fecha) = MONTH(now()) AND usuarios.id = balance_pago.iduser";
$this->cobro = $this->getData($sql, true)[0];


#===========================================
#		Precio Bs. en BolivarCucuta
#===========================================

if( $this->isUser(1) ){

	$url="http://bolivarcucuta.com/";

	$htm = file_get_contents($url);
	$str = '<div id="bsftv">';
	$arr = explode($str, $htm);
	$arr = explode('</div', $arr[1]);
	$this->bsftv = $arr[0];

}

#===========================================
#		Resumen de ventas de CyberClick
#===========================================


	# ClickStore 1

$sql = "SELECT CONCAT(FORMAT(SUM(precio_cliente),2),'$') as cyber1 FROM `cdr_clickbilling` WHERE id_user = 228 AND DATE(fecha) = DATE(now())";
$this->cyberClick = $this->getData($sql, true);

$sql = "SELECT CONCAT(FORMAT(SUM(monto),2),'$') as elect1 FROM `recargas` WHERE usuario = 228 AND DATE(fecha) = DATE(now()) AND respuesta = 1";
$this->electroClick = $this->getData($sql, true);

$sql = "SELECT lastms from pkg_sip WHERE pkg_sip.id_user = 228 ORDER BY lastms DESC LIMIT 1";
$this->cyberConex1 = $this->getData($sql, true)[0];

	# ClickStore 2

$sql = "SELECT CONCAT(FORMAT(SUM(precio_cliente),2),'$') as cyber2 FROM `cdr_clickbilling` WHERE id_user = 254 AND DATE(fecha) = DATE(now())";
$this->cyberClick2 = $this->getData($sql, true);

$sql = "SELECT CONCAT(FORMAT(SUM(monto),2),'$') as elect2 FROM `recargas` WHERE usuario = 254 AND DATE(fecha) = DATE(now()) AND respuesta = 1";
$this->electroClick2 = $this->getData($sql, true);

$sql = "SELECT lastms from pkg_sip WHERE pkg_sip.id_user = 254 ORDER BY lastms DESC LIMIT 1";
$this->cyberConex2 = $this->getData($sql, true)[0];


	# ClickStore 3

$sql = "SELECT CONCAT(FORMAT(SUM(precio_cliente),2),'$') as cyber2 FROM `cdr_clickbilling` WHERE id_user = 188 AND DATE(fecha) = DATE(now())";
$this->cyberClick3 = $this->getData($sql, true);

$sql = "SELECT CONCAT(FORMAT(SUM(monto),2),'$') as elect2 FROM `recargas` WHERE usuario = 188 AND DATE(fecha) = DATE(now()) AND respuesta = 1";
$this->electroClick3 = $this->getData($sql, true);

$sql = "SELECT lastms from pkg_sip WHERE pkg_sip.id_user = 188 ORDER BY lastms DESC LIMIT 1";
$this->cyberConex3 = $this->getData($sql, true)[0];


#===========================================
#		Resumen de ventas del dia
#===========================================

$sql ='SELECT proveedor, CONCAT(pais," - ",prefix) as destino, CEIL( (SUM(billsec) / 60 ) ) as min, SUM( ceil( (billsec/60) ) ) as minred FROM `cdr_clickbilling` WHERE date(fecha) = curdate() AND billsec > 10 GROUP BY proveedor, prefix ORDER BY SUM(billsec) DESC LIMIT 5';

$this->resHoy = $this->getData($sql, true);

#===========================================
#		Resumen de ventas clientes
#===========================================

if( $this->isUser(2,3,4) ) {

	$id = $this->sessionGet("id");
	$sql="SELECT CONCAT(pais,' - ',prefix) as destino, CONCAT( CEIL( (SUM(billsec) / 60 ) ), ' Min' ) as min, FORMAT(SUM(precio_cliente),0) as precio, FORMAT(SUM(util_cliente),0) as utilidad, FORMAT(SUM(costo_cliente),0) as costo  FROM `cdr_clickbilling` WHERE id_user = ". $id ." AND date(fecha) = date(now()) AND billsec > 10 GROUP BY prefix ORDER BY SUM(billsec) DESC";
	$this->dataClient = $this->getData($sql, true);

	$sql = "SELECT FORMAT(SUM(precio_cliente),2) as precio, FORMAT(SUM(util_cliente),2) as utilidad, FORMAT(SUM(costo_cliente),2) as costo FROM cdr_clickbilling WHERE id_user = ". $id ." AND date(fecha) = date(now()) ";
	$this->resumen = $this->getData($sql, true)[0];



	if( $this->isUser(3) ) {

		$sql ="SELECT fecha, estado, nombre_cliente, monto_bs, n_comprobante,img FROM `giros` WHERE id_user = ". $id ." ORDER by fecha DESC LIMIT 5";
		$this->dataClientGiros = $this->getData($sql, true);

	}


}

?>
