#include <dht11.h>
#include <OneWire.h>
#include <LiquidCrystal.h>
#include <Stepper.h> 


// DS18S20 Temperature chip i/o
OneWire ds(2);  // on pin 3
byte i;
byte present = 0;
byte type_s;
byte data[12];
byte addr[8];
float celsius;

dht11 sensor; //Inicializa sensor
const int port = A1;
const int stepsPerRevolution = 500; 

const int releLuz = 7;
const int releAquecedor = 6;
int segundos = 00;
  int minutos = 21;
  int horas = 12;
/*Display*/
LiquidCrystal lcd(22, 24, 26, 28, 30, 32);

//Inicializa a biblioteca utilizando as portas de 8 a 11 para 
//ligacao ao motor 
Stepper myStepper(stepsPerRevolution, 8,10,9,11); 

/* Temperatura da agua */
// Porta do pino de sinal do DS18B20
#define ONE_WIRE_BUS 2

/* LDR - Luminosidade */
int sensorLDR = 0;      //Pino analógico em que o sensor está conectado.
int valorSensor = 0; //Usada para ler o valor do sensor em tempo real.

// Define uma instancia do oneWire para comunicacao com o sensor
OneWire oneWire(ONE_WIRE_BUS);
 
// Armazena temperaturas minima e maxima
float tempMin = 999;
float tempMax = 0;
 
void setup() {
  Serial.begin(9600);
  pinMode(port, OUTPUT);
  pinMode(8, OUTPUT);   
  pinMode(9, OUTPUT);
  pinMode(10, OUTPUT);

  lcd.begin(16, 4);
   //Determina a velocidade inicial do motor 
  myStepper.setSpeed(60);

  pinMode(releLuz, OUTPUT);
  pinMode(releAquecedor, OUTPUT);
  Serial.begin(9600);
}

void loop() {
  if ( !ds.search(addr)) {
    Serial.println("No more addresses.");
    Serial.println();
    ds.reset_search();
    delay(250);
    return;
  }
  ds.reset();
  ds.select(addr);
  ds.write(0x44, 1);        // start conversion, with parasite power on at the end 
  delay(750);     // maybe 750ms is enough, maybe not
  // we might do a ds.depower() here, but the reset will take care of it.
  
  present = ds.reset();
  ds.select(addr);    
  ds.write(0xBE);         // Read Scratchpad

  for ( i = 0; i < 9; i++) {           // we need 9 bytes
    data[i] = ds.read();
  }
  int16_t raw = (data[1] << 8) | data[0];
  if (type_s) {
    raw = raw << 3; // 9 bit resolution default
    if (data[7] == 0x10) {
      // "count remain" gives full 12 bit resolution
      raw = (raw & 0xFFF0) + 12 - data[6];
    }
  } else {
    byte cfg = (data[4] & 0x60);
    // at lower res, the low bits are undefined, so let's zero them
    if (cfg == 0x00) raw = raw & ~7;  // 9 bit resolution, 93.75 ms
    else if (cfg == 0x20) raw = raw & ~3; // 10 bit res, 187.5 ms
    else if (cfg == 0x40) raw = raw & ~1; // 11 bit res, 375 ms
    //// default is 12 bit resolution, 750 ms conversion time
  }
 celsius = (float)raw / 16.0;
  Serial.println(celsius);

  if(celsius < 25){
      digitalWrite(releAquecedor, HIGH);
   }else if(celsius >= 28){
      digitalWrite(releAquecedor, LOW);
   } 
   //Lendo o valor do sensor.
  int valorSensor = analogRead(sensorLDR);
   Serial.print("LDR: ");
   Serial.println(valorSensor);
  
  sensor.read(port);
  Serial.print("Temperatura (oC): ");
  Serial.println(sensor.temperature);
  Serial.print("Umidade (%): ");
  Serial.println(sensor.humidity);

  lcd.setCursor(0, 0);
  // print the number of seconds since reset:
  lcd.print("Temperatura: ");
  lcd.print(sensor.temperature);

  lcd.setCursor(0, 1);
  // print the number of seconds since reset:
  lcd.print("Umidade: ");
  lcd.print(sensor.humidity);

  lcd.setCursor(4, 2);
  // print the number of seconds since reset:
  lcd.print("Temp. agua: ");
  lcd.print(celsius);

  lcd.setCursor(4, 3);
  // print the number of seconds since reset:
  lcd.print("Luminosidade: ");
  lcd.print(valorSensor);

  if (segundos == 60){
    minutos++;
    segundos = 0;
  }

  if(minutos == 60){
    horas++;
    minutos = 0;
  }

  if (horas == 24){
    horas = 0;
  }
  
  if(horas >= 8 && horas <= 20){
      digitalWrite(releLuz, HIGH);
    }else{
      digitalWrite(releLuz, LOW);
    }
    if(horas == 23 || horas == 7 || horas == 15){
        if(minutos == 0 && segundos == 0){
          //Gira o motor no sentido horario a 90 graus
            myStepper.step(-140); 
        }
    } 
  Serial.print(horas);
  Serial.print(":");
  Serial.print(minutos);
  Serial.print(":");
  Serial.println(segundos);
  segundos++;
}

