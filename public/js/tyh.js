// Cuando se envía el formulario
document.querySelector("form").addEventListener("submit", (event) => {
    event.preventDefault();
    // Previene el comportamiento por defecto del formulario
    let dato = document.getElementById("dato").value;
    console.log("dato eviado: ", dato);
    // Envía una solicitud POST al servidor Node.js
    fetch("http://localhost:3000/led", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
        },
        body: JSON.stringify({ dato }),
    })
        .then((response) => response.json())
        .then((data) => {
            console.log(data);
        })
        .catch((error) => {
            console.error(error);
        });
});

// Conectarse al servidor MQTT
var cliente = mqtt.connect("ws://broker.emqx.io:8083/mqtt");

// Al conectarse, suscribirse al tópico que contiene los datos
cliente.on("connect", function () {
    cliente.subscribe("sensor:temperatura");
});

// Al recibir un mensaje, actualizar el contenido de la página web
cliente.on("message", function (tópico, mensaje) {
    // Convertir el mensaje a una cadena de texto
    var datos = mensaje.toString();
    if (datos.length == 5) {
        $("#datos").text(`${datos}°`);
        $("#temperatura").text(`${datos}°C`);
    }
    // Actualizar el contenido de la página web
});