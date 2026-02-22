<!--Paypal API-->

<!-- Para cambiar al entorno de producción usar: https://www.paypal.com/cgi-bin/webscr -->
<form action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post" id="form_pay">

    <!-- Valores requeridos -->
    <input type="hidden" name="business" value="sb-3qydc27896926@business.example.com">
    <input type="hidden" name="cmd" value="_xclick">
    <input type="hidden" name="item_name" value="Lampara de escritorio" required="">

    <!-- Establecer el precio y monto-->
    <input type="hidden" name="amount" value="13.00" required="">
    
    <!-- Establecer la divisa-->
    <input type="hidden" name="currency_code" value="MXN">
    
    <!-- Establecer la cantidad-->
    <input type="hidden" name="quantity" value="2" required="">

    <!-- Valores opcionales -->
    <!-- En el siguiente enlace puedes encontrar una lista completa de Variables HTML para pagos estándar de PayPal. -->
    <!-- https://developer.paypal.com/docs/paypal-payments-standard/integration-guide/Appx-websitestandard-htmlvariables/ -->
    
    <!--Regresar-->
    
    <!-- Boton de acceso -->
    <button type="submit" class="btn btn-success">Pagar ahora con Paypal!</button>
    
</form>
<!--Paypal API-->