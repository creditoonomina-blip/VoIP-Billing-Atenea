<?php

$this->logeado(true);


$qryNoConectadas = $this->getData("SELECT HOUR(fecha) as myTime, count(duracion) as NOCONECTADAS FROM historico WHERE usuario = '{$this->sessionGet("nombre")}' AND fecha >= DATE_SUB(NOW(),INTERVAL 1 DAY) AND DAY(fecha)=DAY(now()) AND duracion > 5 AND duracion < 10 group by myTime ORDER BY `historico`.`fecha` ASC");

$qryConectadas = $this->getData("SELECT HOUR(fecha) as myTime, count(duracion) as Conectadas FROM historico WHERE usuario = '{$this->sessionGet("nombre")}' AND fecha >= DATE_SUB(NOW(),INTERVAL 1 DAY) AND DAY(fecha)=DAY(now()) AND duracion > 10 group by myTime");

$finalArray['ok'] = "";
$finalArray['fail'] = "";

$min =0;
$max =0; 

foreach ($qryConectadas as $indx => $value) {
    $max = ($max<$indx?$indx:$max);
}

foreach ($qryNoConectadas as $indx => $value) {
    $max = $max<$indx ? $indx : $max;
}

for ($i=0; $i < $max; $i++) { 
    $finalArray['ok'] .= (!isset($qryConectadas[$i]) ? 0 : $qryConectadas[$i]).',';
    $finalArray['fail'] .= (!isset($qryNoConectadas[$i]) ? 0 : $qryNoConectadas[$i]).',';
}

$finalArray['ok'] = ($finalArray['ok'] == "" ? '0' : substr($finalArray['ok'],0,-1));
$finalArray['fail'] = ($finalArray['fail'] == "" ? '0' : substr($finalArray['fail'],0,-1));

?>

lineChart.load({
        columns: [
            ['Conectadas', <?=$finalArray['ok']?>],
            ['No Conectadas', <?=$finalArray['fail']?>]

        ]
    });

<?php die();?>