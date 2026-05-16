
// server.js
var express = require('express');  
var app = express();  
var httpServer = require("http").createServer(app);  
var five = require("johnny-five");  
var io=require('socket.io')(httpServer); 
var port = 3000; 
 
app.use(express.static(__dirname));
app.get('/', function(req, res) {  
        res.sendFile(__dirname + '/index.html');
});
 
httpServer.listen(port);  
console.log('Server available at http://localhost:' + port);  
var trinta, tdois, tquatro, tseis, toito, quarenta;
var qdois, qquatro, qseis, qoito, cinquenta, cdois;
var tum, ttres, tcinco, tsete, tnove, qum;
var qtres, qcinco, qsete, qnove;
var cqum, ctres, quatro, oito, dez, onze, doze;
var atres, acinco, adez, aonze, valor;

/* Conexão com o Arduino iniciando ... */ 
var board = new five.Board();  
board.on("ready", function() {  
    console.log('Arduino conectado');
    
    /* PISO SUPERIOR */
    trinta = new five.Pin(30); //VENTILADOR

    toito = new five.Pin(38); //BANHEIRO
    quarenta = new five.Pin(40); //ESCRITORIO

    qdois = new five.Pin(42); //RGB QUARTO 2
    qquatro = new five.Pin(44); //RGB QUARTO 2
    qseis = new five.Pin(46); //RGB QUARTO 2
    qdois.high();
    qquatro.high();
    qseis.high();

    qoito = new five.Pin(48); //RGB QUARTO 1
    cinquenta = new five.Pin(50); //RGB QUARTO 1
    cdois = new five.Pin(52); //RGB QUARTO 1
    qoito.high();
    cinquenta.high();
    cdois.high();

    /* PISO INFERIOR */
    tum = new five.Pin(31); // SEM USO
    ttres = new five.Pin(33); // SEM USO
    tcinco = new five.Pin(35); // SEM USO
    tum.high();
    ttres.high();
    tcinco.high();

    tsete = new five.Pin(37); //RGB GARAGEM
    tnove = new five.Pin(39); //RGB GARAGEM
    qum = new five.Pin(41); //RGB GARAGEM
    tsete.high();
    tnove.high();
    qum.high();

    qtres = new five.Pin(43); //VARANDA

    qcinco = new five.Pin(45); //RGB COZINHA
    qsete = new five.Pin(47); //RGB COZINHA
    qnove = new five.Pin(49); //RGB COZINHA
    qcinco.high();
    qsete.high();
    qnove.high();
    
    cqum = new five.Pin(51); // SALA 
    ctres = new five.Pin(53); //DESPENSA

    /* EXTERNO */
    quatro = new five.Pin(4); //LUZ EXTERNA
    oito = new five.Pin(8); // MOTOR PISCINA
    dez = new five.Pin(9); //LED PISCINA
    onze = new five.Pin(11); //LASER
    doze = new five.Pin(12); //BUZZER

    /* ANALÓGICOS */
    atres = new five.Sensor("A3"); // LDR LASER
    acinco = new five.Sensor("A5");//MEDIDOR DE TENSÃO
    adez = new five.Sensor("A10"); // LM35 
    aonze = new five.Sensor("A11"); //LDR EXTERNO

    adez.on("change", function() {
      valor = ((this.value - 30) / 1.5) + 10;
      if (valor > 25) {
        trinta.high();
      }else{
        trinta.low();
      };
    });

    atres.on("change", function() {
      onze.query(function(state) {
        if (state.value == 1) {
          if(atres.value < 400){
            doze.high();
          }else{
            doze.low();
          }
        }
      });
    });

    aonze.on("change", function(){
      if (aonze.value < 10) {
        quatro.high();
      }else{
        quatro.low();
      };
    }); 
});
 
io.on('connection', function (socket) {  
        console.log(socket.id); // imprime no console(terminal) o id do Socket criado para o arduino

        /* PISO SUPERIOR */
        socket.on('carregarP1', function (data){
          toito.query(function(state) {
           socket.emit('cBanheiro', state.value);
          });

          quarenta.query(function(state) {
           socket.emit('cEscritorio', state.value);
          });

          qquatro.query(function(state) {
           socket.emit('cQuarto2', state.value);
          });

          cinquenta.query(function(state) {
           socket.emit('cQuarto1', state.value);
          });
        });

        socket.on('quarto1', function (data){
          cinquenta.query(function(state) {
           if (state.value == 1){
             cinquenta.low();
             qoito.low();
             cdois.low();
             socket.emit('valQ1', (state.value));
           }else if(state.value == 0){
             cinquenta.high();
             qoito.high();
             cdois.high();
             socket.emit('valQ1', (state.value));
           }; 
          });
        });

        socket.on('quarto2', function (data){
          qquatro.query(function(state) {
           if (state.value == 1){
             qdois.low();
             qquatro.low();
             qseis.low();
             socket.emit('valQ2', (state.value));
           }else if(state.value == 0){
             qdois.high();
             qquatro.high();
             qseis.high();
             socket.emit('valQ2', (state.value));
           }; 
          });
        });

        socket.on('banheiro', function (data){
          toito.query(function(state) {
           if (state.value == 0){
             toito.high();
             socket.emit('valBan', state.value);
           }else if(state.value == 1){
             toito.low();
             socket.emit('valBan', state.value);
           };
          });
        });

        socket.on('escritorio', function (data){
          quarenta.query(function(state) {
           if (state.value == 0){
             quarenta.high();
             socket.emit('valEsc', state.value);
           }else if(state.value == 1){
             quarenta.low();
             socket.emit('valEsc', state.value);
           };
          });
        });

        /* PISO INFERIOR */
        socket.on('carregarP2', function (data){
          cqum.query(function(state) {
           socket.emit('cSala', state.value);
          });

          qsete.query(function(state) {
           socket.emit('cCozinha', state.value);
          });

          ctres.query(function(state) {
           socket.emit('cDespensa', state.value);
          });

          qtres.query(function(state) {
           socket.emit('cVaranda', state.value);
          });

          tnove.query(function(state) {
           socket.emit('cGaragem', state.value);
          });
        });

        socket.on('sala', function (data){
          cqum.query(function(state) {
           if (state.value == 1){
             cqum.low();
             socket.emit('valSala', (state.value));
           }else if(state.value == 0){
             cqum.high();
             socket.emit('valSala', (state.value));
           }; 
          });
        });

        socket.on('cozinha', function (data){
          qsete.query(function(state) {
           if (state.value == 1){
             qcinco.low();
             qsete.low();
             qnove.low();
             socket.emit('valCoz', (state.value));
           }else if(state.value == 0){
             qcinco.high();
             qsete.high();
             qnove.high();
             socket.emit('valCoz', (state.value));
           }; 
          });
        });

        socket.on('despensa', function (data){
          ctres.query(function(state) {
           if (state.value == 0){
             ctres.high();
             socket.emit('valDes', state.value);
           }else if(state.value == 1){
             ctres.low();
             socket.emit('valDes', state.value);
           };
          });
        });

        socket.on('varanda', function (data){
          qtres.query(function(state) {
           if (state.value == 0){
             qtres.high();
             socket.emit('valVar', state.value);
           }else if(state.value == 1){
             qtres.low();
             socket.emit('valVar', state.value);
           };
          });
        });

        socket.on('garagem', function (data){
          tnove.query(function(state) {
           if (state.value == 1){
             tsete.low();
             tnove.low();
             qum.low();
             socket.emit('valGar', (state.value));
           }else if(state.value == 0){
             tsete.high();
             tnove.high();
             qum.high();
             socket.emit('valGar', (state.value));
           }; 
          });
        });

        /* INFORMAÇÕES */

        socket.on('carregaInfo', function (data){
          onze.query(function(state) {
           socket.emit('cAlarme', state.value);
          });

          dez.query(function(state) {
           socket.emit('cLedPiscina', state.value);
          });

          oito.query(function(state) {
           socket.emit('cMotor', state.value);
          });

          socket.emit('clm35', valor);
        });

        socket.on('alarme', function (data){
          onze.query(function(state){
            if (state.value == 1) {
              onze.low();
              socket.emit('valAlarme', (state.value));
            }else if(state.value == 0){
              onze.high();
              socket.emit('valAlarme', (state.value));
            };
          });
        });

        socket.on('ledPiscina', function (data){
          dez.query(function(state){
            if (state.value == 1) {
              dez.low();
              socket.emit('valLedPiscina', (state.value));
            }else if(state.value == 0){
              dez.high();
              socket.emit('valLedPiscina', (state.value));
            };
          });
        });

        socket.on('motor', function (data){
          oito.query(function(state){
            if (state.value == 1) {
              oito.low();
              socket.emit('valMotor', (state.value));
            }else if(state.value == 0){
              oito.high();
              socket.emit('valMotor', (state.value));
            };
          });
        });
        
        socket.on('lm35', function (data){
            socket.emit('valTemp', valor);
        });        
    });        
