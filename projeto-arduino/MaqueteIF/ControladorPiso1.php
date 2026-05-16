<?php
/**
* Classe que controla a página do piso 1
*/
$gCasa= new ControladorPiso1;
class ControladorPiso1{
private $port;

	//Método construtor
	function __construct() {
		// Conecta na porta com permissão de leitura e escrita
		$this->setPort(fopen('/dev/cu.usbmodem1421', 'w+'));
		// pega o valor de 'acao'
		$acao = $_GET['acao'];
		//se variavel não for nula (vazia), chama o processarAcao com a $acao
		if(isset($acao)){
			$this->processarAcao($acao);
		}else{ // Caso o contrário exibe um alerta de que a ação não existe
			echo("<script type='text/javascript'> alert('Nenhuma acao a ser processada.'); </script>");
		}
	}
	// Função/Método processarAcao
	public function processarAcao($acao){
		//Se acao for igual a despensa, chama o método despensa
		if($acao == "despensa"){
			$this->despensa();
		}else if($acao == "sala"){ //Se acao for igual a sala, chama o método sala
			$this->sala();
		}else if($acao == "cozinha"){ //Se acao for igual a cozinha, chama o método cozinha
			$this->cozinha();
		}else if($acao == "varanda"){ //Se acao for igual a varanda, chama o método varanda
			$this->varanda();
		}else if($acao == "garagem"){ //Se acao for igual a garagem, chama o método garagem
			$this->garagem();
		}else{ // Caso o contrário chama o método padrao
			$this->padrao(); 
		}
		fclose($port);//desconecta com o arduino
		echo('<script>location.href="piso1.php";</script>');//fecha a janela
	}
	// Método getPort que vai retornar a porta
	public function getPort(){
		return $this->port;
	}
	// Método setPort que vai guardar o valor da porta
	public function setPort($port){
		$this->port = $port;
	}
    // Função despensa que vai escrever na porta serial o número '1'
	public function despensa(){
		fwrite($this->getPort(), '1');
	}
	// Função sala que vai escrever na porta serial o número '2'
	public function sala(){
		fwrite($this->getPort(), '2');
	}
	// Função cozinha que vai escrever na porta serial o número '3'
	public function cozinha(){
		fwrite($this->getPort(), '3');
	}
	// Função varanda que vai escrever na porta serial o número '4'
	public function varanda(){
		fwrite($this->getPort(), '4');
	}
	// Função garagem que vai escrever na porta serial o número '5'
	public function garagem(){
		fwrite($this->getPort(), '5');
	}
}
?>
