<?php
$ttyPath = '/dev/cu.usbmodem1411';
if (count($argv) < 2) { // Esperamos que o número de "piscadas" seja passado como parâmetro
  exit(1);
}
$blinkTimes = (int) $argv[1]; // Lendo o parâmetro com a quantidade de "piscadas"
$ttyHandler = fopen($ttyPath, 'r+'); // Abrindo a conexão serial
fwrite($ttyHandler, (string) $blinkTimes); // Escrevendo a quantidade na conexão
fclose($ttyHandler); // Fechando a conexão

?>