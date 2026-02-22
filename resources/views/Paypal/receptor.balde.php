<!--Paypal API-->
<?php
    // Para cambiar al entorno de producción usar: www.paypal.com
    $paypal_hostname = 'www.sandbox.paypal.com';

    // El token lo obtenemos en las opciones de nuestra cuenta Paypal cuando activamos PDT
    $pdt_identity_token = '';

    $tx = $_GET['tx'];

    $query = "cmd=_notify-synch&tx=$tx&at=$pdt_identity_token";

    $request = curl_init();
    // Establecemos las opciones necesarias para realizar la solicitud a paypal
    curl_setopt($request, CURLOPT_URL, "https://$paypal_hostname/cgi-bin/webscr");
    curl_setopt($request, CURLOPT_POST, TRUE);
    curl_setopt($request, CURLOPT_RETURNTRANSFER, TRUE);
    curl_setopt($request, CURLOPT_POSTFIELDS, $query);

    // Opciones recomendadas especialmente en entornos de producción
    curl_setopt($request, CURLOPT_SSL_VERIFYPEER, TRUE);
    // Si tu servidor no incluye los certificados verisign predeterminados debes establecer
    // la ruta del certificado verisign cacert.pem, lo puedes descargar en: https://curl.se/docs/caextract.html
    //curl_setopt($request, CURLOPT_CAINFO, __DIR__ . '\cacert.pem');
    curl_setopt($request, CURLOPT_SSL_VERIFYHOST, 2);
    curl_setopt($request, CURLOPT_HTTPHEADER, array("Host: $paypal_hostname"));

    // Ejecutamos la solicitud
    $response = curl_exec($request);
    curl_close($request);

    if (!$response) {
        //HTTP ERROR
        echo "Error";
        return;
    }

    // Dividimos $response por líneas
    $lines = explode("\n", trim($response));
    $keyarray = array();

    // Validamos la respuesta
    if (strcmp($lines[0], "SUCCESS") == 0) {
        // Procesamiento exitoso
        // ... (tu código de procesamiento aquí)

        echo "<h1>¡Hemos procesado tu pago exitosamente!</h1> 
        <hr>
        Vuelve a comprar dando clic aqui</hr>";
    } else if (strcmp($lines[0], "FAIL") == 0) {
        // Procesamiento fallido
        // ... (tu código de manejo de errores aquí)

        echo "FAIL";
    }
?>

<a href="{{ url('login') }}" class="btn btn-warning">Pagar</a>
<!--Paypal API-->
