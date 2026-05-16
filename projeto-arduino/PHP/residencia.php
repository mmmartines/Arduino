<?php
/**
*  Página que faz o tratamento do piso 1
*/
$ttyPath = '/dev/cu.usbmodem1411';
	function lerArduino($op){
		// O comando fopen abre a porta ACM0 e dá a permissão de leitura e escrita(w+)
		$port = fopen($ttyPath, 'w+');
		//Define o valor de tempo limite em fluxo 
		stream_set_timeout($port, 1);
		//Retorna TRUE em caso de sucesso ou FALSE em caso de falha.
		stream_set_blocking($port,0);
		//Escreve na porta a operação selecionada; 
		fwrite($port, $op);
		$retorno = '';
		//Loop que fica lendo a porta até que tamanho do retorno seja maior que 0(zero) 
		while(true){
			$ex = fread($port, 1);
			if (strlen($ex)>0){
				$retorno = $ex;
				break;
			}
		}
		//Fecha a porta 
		fclose($port);
		//Retorna o valor lido da serial
		return $retorno;
	}
?>

<!doctype html>
<html>
<head>
	<meta charset="UTF-8"/>
	<title>Servidor de Automação | Arduino | PHP</title>
	<link rel="stylesheet"type="text/css" href="css/flaticon.css">
	<link rel="stylesheet"type="text/css" href="estilo.css">	
</head>
<body>
	<div id="site">
		<div id="titulo">
			<h1 class="titulo">Servidor de Automação | Arduino | PHP</h1>
			<h2 class="subtitulo">Projeto desenvolvido por Igor Leite, Matheus Marques e Igor Matheus</h2>			
		</div>
		<div id="menu">
			<ul>
				<a href="index.php"><li>Home</li></a>			
				<a href="residencia.php"><li>Residência</li></a>
			</ul>
		</div>

		<div id="conteudo">
			<div class="linha1">
				<!-- Link que chama a classe php de controle -->
				<a href="controladorResidencia.php?acao=varanda">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('q')
						$lido  = lerArduino('q');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="flaticon-laundry8 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="flaticon-laundry8 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle -->
				<a href="controladorResidencia.php?acao=quarto01">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('w')
						$lido  = lerArduino('w');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-electronic55 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-electronic55 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle-->
				<a href="controladorResidencia.php?acao=quarto02">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('e')
						$lido  = lerArduino('e');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-covered18 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-covered18 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
			</div>
			<div class="linha2">
			    <!-- Link que chama a classe php de controle-->
				<a href="controladorResidencia.php?acao=sala_jantar">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('r')
						$lido  = lerArduino('r');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-livingroom7 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-livingroom7 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle-->
				<a href="controladorResidencia.php?acao=corredor">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('t')
						$lido  = lerArduino('t');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-car5 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-car5 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle -->
				<a href="controladorResidencia.php?acao=banheiro">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('q')
						$lido  = lerArduino('y');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="flaticon-laundry8 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="flaticon-laundry8 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle -->
				<a href="controladorResidencia.php?acao=sala_estar">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('q')
						$lido  = lerArduino('u');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="flaticon-laundry8 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="flaticon-laundry8 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle -->
				<a href="controladorResidencia.php?acao=cozinha">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('q')
						$lido  = lerArduino('i');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="flaticon-laundry8 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="flaticon-laundry8 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle -->
				<a href="controladorResidencia.php?acao=lavanderia">
					<?php
					    // A variável $lido recebe o boolean de retorno da função lerArduino('q')
						$lido  = lerArduino('o');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="flaticon-laundry8 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="flaticon-laundry8 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
			</div>
		</div>

		<div id="rodape">
			<p> Todos os direitos reservados</p>
		</div>
	</div>
</body>
</html>
