$(function () {
"use strict";
 

var content = $('#content');
var input = $('#input');
var status = $('#status');

var botao = $('.botao');
 

window.WebSocket = window.WebSocket || window.MozWebSocket;
 
// verifica se o navegador suporta websocketws
if (!window.WebSocket) {
content.html($('<p>', { text: 'Sorry, but your browser doesn\'t '
+ 'support WebSockets.'} ));
input.hide();
$('span').hide();
return;
}
 
// open connection
var connection = new WebSocket('ws://localhost:1337'); //IP do servidor
 
connection.onopen = function () {
	input.removeAttr('disabled');
	status.text('digite o comando:')
};
 
connection.onerror = function (error) {
// em caso de problemas com a conexão
content.html($('<p>', { text: 'Problemas com a conexão, ou o servidor nao esta ativo' } ));
};

connection.onmessage = function (message) {
	
	addMessage(message.data);
	input.removeAttr('disabled');
};
 
/**
* Send mesage when user presses Enter key
*/
input.keydown(function(e) {
	
	if (e.keyCode === 13) {
	var msg = $(this).val();
	if (!msg) {
		return;
	}
	// send the message as an ordinary text
	connection.send(msg);
	$(this).val('');

	// disable the input field to make the user wait until server
	// sends back response
	input.attr('disabled', 'disabled');
 	
	}
});
 
botao.click(function(e) {
	//A PRIMEIRA POSICAO DA STRING É O VALOR RECEBIDO DO BOTÃO, AS OUTRAS SÃO AS PORTAS ONDE HÁ ALGUM LED CONECTADO
	//CASO O PRIMEIRO VALOR NÃO EXISTA ENTRE OS OUTROS NÃO OCORRE NADA. 
	//AS PORTAS 0 e 1 DO ARDUINO SÃO SEPARADAS PARA COMUNICAÇÃO E NÃO DEVEM SER UTILIZADAS PARA LIGAR LEDS PARA EVITAR PROBLEMAS DE COMUNICAÇÃO
	var porta =  $(this).val() + ",2,3,4,5,6,7,8,9,10,11,12,13";
	connection.send(porta);
	
});

/**
* Add message to the chat window
*/
function addMessage(message) {
	content.prepend('<p>' + message + '</p><br>');
	}
});
