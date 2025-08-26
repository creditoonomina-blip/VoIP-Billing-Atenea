
<?php
$this->Vista("null");
  require_once('/var/lib/asterisk/agi-bin/phpagi-2.20/phpagi-asmanager.php');

  $server = '127.0.0.1';
  $user = 'jhou';
  $pass = '1q2w3e00';

  $asm = new AGI_AsteriskManager();
  if($asm->connect($server,$user,$pass))
  {
      $cmd = $asm->command("core reload");
      $asm->disconnect();
  }

  print_r($cmd);
?>
