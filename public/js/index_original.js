// Mqtt

window.onload = function() {
    mqttElemento(2, '#', 'sistemadeventilacion');
    mqttElemento(2, '#', 'sistemadeiluminacion');
    mqttElemento(2, '#', 'sistemaderiego');
  };
  
  /* ------------------------------------------------------------------------------------------------ */
  
  function mqttElemento(estado, numElemento, texto) {
    const clientId = 'mqttx_f39c405a' + Math.random().toString(16).substr(2, 8);
    const host = 'ws://test.mosquitto.org:8081/mqtt';
    const topico = texto + "/" + numElemento;
  
    const options = {
      keepalive: 60,
      clientId: clientId,
      protocolId: 'MQTT',
      protocolVersion: 4,
      clean: true,
      reconnectPeriod: 1000,
      connectTimeout: 30 * 1000,
      will: {
        topic: 'topico-mqtt',
        payload: 'Connection Closed abnormally..!',
        qos: 0,
        retain: true
      },
    };
  
    console.log('Connecting mqtt client');
    const client = mqtt.connect(host, options);
  
    client.on('error', (err) => {
      console.log('Connection error: ', err);
      client.end();
    });
  
    client.on('reconnect', () => {
      console.log('Reconnecting...');
    });
  
    client.on('connect', () => {
      console.log('Client connected:' + clientId);
      client.subscribe(topico, { qos: 0 });
    });
  
    // Publish
    client.publish(topico, estado.toString(), { qos: 0, retain: true });
  
    let nuevoTexto;
    switch (texto) {
      case 'ventilacion':
        nuevoTexto = 'Ventilación';
        break;
      case 'iluminacion':
        nuevoTexto = 'Iluminación';
        break;
      case 'sistemaderiego':
        nuevoTexto = 'Sistema de Riego';
        break;
      default:
        console.error('No se pudo xd');
        return;
    }
  
    // Received
    client.on('message', (receivedTopic, message, packet) => {
      console.log('Received Message: ' + message.toString() + '\nOn topic: ' + receivedTopic);
  
      var elementoNum = receivedTopic.match(/\d+/);
      var textoElemento = receivedTopic.match(/[a-zA-Z]+/);
      var checkboxElemento = document.getElementById('cuadro-' + elementoNum[0]);
      var elemPrendido = "";
  
      switch (textoElemento.toString()) {
        case "ventilacion":
          textoElemento = "ventilador-";
          elemPrendido = "ventilador-prendido.gif";
          break;
        case "iluminacion":
          textoElemento = "foco-";
          elemPrendido = "foco-prendido.avif";
          break;
        case "sistemaderiego":
          textoElemento = "bomba-";
          elemPrendido = "bomba-prendido.gif";
          break;
      }
  
      var imagenElemento = document.getElementById(textoElemento + elementoNum[0]);
      var numEstado = parseInt(message.toString()); 
  
      if (imagenElemento) {
        if (numEstado === 1) {
          checkboxElemento.checked = true;
          imagenElemento.src = "img/" + elemPrendido;
        } else if (numEstado === 0) {
          checkboxElemento.checked = false;
          imagenElemento.src = "img/" + textoElemento + "apagado.avif";
        }
      }
  
      if (numEstado === 1 || numEstado === 0) {
        editarBD(elementoNum[0], numEstado, nuevoTexto);
      }
    });
  }
  
  /* ------------------------------------------------------------------------------------------------ */
  
  // Editar la base de datos
  
  /* ------------------------------------------------------------------------------------------------ */
  
  function editarBD(numero, estado, nuevoTexto) {
    let nuevaUrl;
    switch (nuevoTexto) {
      case "Ventilación":
        nuevaUrl = "elemento-ventilacion";
        break;
      case "Iluminación":
        nuevaUrl = "elemento-iluminacion";
        break
      case "Sistema de Riego":
        nuevaUrl = "elemento-riego";
        break
      default:
        break;
    }
    $.ajax({
      type: "POST",
      url: nuevaUrl,
      data: {
        _token: '{{ csrf_token() }}',
        numero: numero,
        estado: estado,
        nuevoTexto: nuevoTexto
      },
      success: function(response) {
        console.log('Se actualizó el elemento', `${nuevoTexto} ${numero}`);
      },
      error: function(xhr, status, error) {
        console.error('Error al actualizar el estado:', error);
      }
    });
  }
  
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  
  // Ventilación
  
  /* ------------------------------------------------------------------------------------------------ */
  
  function cambiarEstadoVentilador(numero, checkbox) {
    var ventilador = document.getElementById(`ventilador-${numero}`);
  
    if (checkbox.checked) {
      ventilador.src = "img/ventilador-prendido.gif";
      mqttElemento(1, numero, 'sistemadeventilacion');
    } else {
      ventilador.src = "img/ventilador-apagado.avif";
      mqttElemento(0, numero, 'sistemadeventilacion');
    }
  }
  
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  
  // Iluminación
  
  /* ------------------------------------------------------------------------------------------------ */
  
  function cambiarEstadoFoco(numero, checkbox) {
    var foco = document.getElementById(`foco-${numero}`);
  
    if (checkbox.checked) {
      foco.src = "img/foco-prendido.avif";
      mqttElemento(1, numero, 'sistemadeiluminacion');
    } else {
      foco.src = "img/foco-apagado.avif";
      mqttElemento(0, numero, 'sistemadeiluminacion');
    }
  }
  
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  /* ------------------------------------------------------------------------------------------------ */
  
  // Sistema de Riego
  
  /* ------------------------------------------------------------------------------------------------ */
  
  function cambiarEstadoBomba(numero, checkbox) {
    var bomba = document.getElementById(`bomba-${numero}`);
  
    if (checkbox.checked) {
      bomba.src = "img/bomba-prendido.gif";
      mqttElemento(1, numero, 'sistemaderiego');
    } else {
      bomba.src = "img/bomba-apagado.avif";
      mqttElemento(0, numero, 'sistemaderiego');
    }
  }