var j5 = require("johnny-five");

var OUTPUT = 1;
var analogPin = j5.Pin.ANALOG;
var valida = false;

var ArduinoFirmata = require('arduino-firmata');
board = new ArduinoFirmata();

//board.connect(); // use default arduino
board.connect('/dev/cu.usbmodem1421');


board.led = function(pino) {
    console.log('pino: ' + pino);
    this.digitalWrite(pino, !valida);
    valida = !valida;
}

board.on('connect', function(){

  console.log("board version "+board.boardVersion);
  // your-code-here


});
	
