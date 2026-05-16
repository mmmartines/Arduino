# Projetos Arduino e Automação

Este repositório contém uma coleção de projetos desenvolvidos com Arduino, integrando hardware, software (Node.js, PHP, S4A) e diversos sensores.

## Estrutura de Pastas e Projetos

### 1. Alarmes e Segurança
*   **[LDR_laser_buzzer.ino](LDR_laser_buzzer.ino)**: Sistema de alarme simples utilizando um laser e um sensor LDR. Quando o feixe de laser é interrompido, o alarme (buzzer) é acionado.

### 2. Automação de Aquário
*   **[AquarioSepin](AquarioSepin/)**: Controlador completo para aquários.
    *   **Monitoramento**: Temperatura da água (DS18B20) e ambiente (DHT11), além de umidade.
    *   **Controle**: Aquecedor e iluminação via relés (com ciclo de 24h).
    *   **Alimentador**: Sistema automático de alimentação usando motor de passo (Stepper).
    *   **Interface**: Display LCD 16x4 para visualização em tempo real.

### 3. Automação Residencial
*   **[BKP - Automação Residencial](BKP%20-%20Automação%20Residencial/)**: Sistema de automação com interface web.
    *   **Tecnologias**: Node.js, Socket.io, Johnny-Five.
    *   **Funcionalidades**: Controle de iluminação (incluindo RGB), ventiladores (baseado em temperatura LM35), motor de piscina e alarme periférico.
*   **[projeto-arduino/MaqueteIF](projeto-arduino/MaqueteIF/)**: Interface PHP para controle de uma maquete residencial.
    *   Comunicação Serial (115200 baud).
    *   Controle de 9 zonas de iluminação independentes (Sala, Cozinha, Quartos, etc).
*   **[projeto-arduino/Node_JS (1, 2 e 3)](projeto-arduino/)**: Diferentes versões e experimentos de servidores Node.js para controle de hardware via WebSockets.

### 4. Física e Educação
*   **[Programas/FrequenciaPendulo](Programas/FrequenciaPendulo/)**: Ferramenta para experimentos de física.
    *   Calcula o período e a frequência de um pêndulo através de um sensor digital.
    *   Exibe os resultados em um display LCD 16x2.

### 5. Scratch for Arduino (S4A)
*   **[S4A](S4A/)**: Projetos e recursos para programação visual.
    *   **S4AFirmware16**: Firmware necessário para conectar o Arduino ao S4A.
    *   **Projeto-Semaforo**: Exemplo de controle de semáforo.
    *   **S4A-Exemplos**: Diversos exemplos (blink, botão, dimmer, RGB, sensor PIR, etc) em formato `.sb`.

### 6. Exemplos de Sensores
*   **[Sensores](Sensores/)**: Esboços (sketches) básicos para testes individuais de sensores:
    *   **DHT11**: Temperatura e Umidade.
    *   **SensorLedInfrered**: Sensor Infravermelho.
    *   **SensorTemperaturaLM35**: Sensor de temperatura analógico.
    *   **SensorUltrasonico**: Medição de distância.

## Documentação
O projeto principal de automação residencial possui documentação detalhada em:
*   `projeto-arduino/Documentação/Documentação Final.odt`
*   `projeto-arduino/Documentação/Relatório Parcial das Atividades.odt`

---
*Este repositório serve como um portfólio de aprendizado e prototipagem em sistemas embarcados e IoT.*
