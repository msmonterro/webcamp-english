<main class="registro">
    <h2 class="registro__heading"><?php echo $titulo; ?></h2>
    <p class="registro__descripcion">Choose your plan</p>

    <div class="paquetes__grid">
        <div class="paquete">
            <h3 class="paquete__nombre">Free Pass</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Virtual Access to WebCamp</li>
            </ul>

            <p class="paquete__precio">$0</p>

            <form method="POST" action="/finalizar-registro/gratis">
                <input class="paquetes__submit" type="submit" value="Free Registration">
            </form>
        </div>

        <div class="paquete">
            <h3 class="paquete__nombre">In-Person Pass</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">In-Person Access to WebCamp</li>
                <li class="paquete__elemento">2-Day Pass</li>
                <li class="paquete__elemento">Access to Workshops and Conferences</li>
                <li class="paquete__elemento">Access to Recordings</li>
                <li class="paquete__elemento">Event T-Shirt</li>
                <li class="paquete__elemento">Food & Drink</li>
            </ul>

            <p class="paquete__precio">$199</p>

            <div id="smart-button-container">
                <div style="text-align: center;">
                    <div id="paypal-button-container"></div>
                </div>
            </div>
        </div>

        <div class="paquete">
            <h3 class="paquete__nombre">Virtual Pass</h3>
            <ul class="paquete__lista">
                <li class="paquete__elemento">Virtual Access to WebCamp</li>
                <li class="paquete__elemento">2-Day Pass</li>
                <li class="paquete__elemento">Access to Workshops and Conferences</li>
                <li class="paquete__elemento">Access to Recordings</li>
            </ul>

            <p class="paquete__precio">$49</p>

            <div id="smart-button-container">
                <div style="text-align: center;">
                  <div id="paypal-button-container-virtual"></div>
                </div>
            </div>
        </div>
    </div>
</main>



<!-- SDK de PayPal (usa tu Client ID sandbox) -->
<script src="https://www.paypal.com/sdk/js?client-id=Ae-feVBFtNglXt-rIKdoi7RF8Ec_4W5ptxBADtkS84l_e1DJ-fChMXWP_blJzTcR5YwdyDSm0dHXgqII&currency=USD"></script>

 <script>
    function initPayPalButton() {
      paypal.Buttons({
        style: {
          shape: 'rect',
          color: 'blue',
          layout: 'vertical',
          label: 'pay',
        },

        createOrder: function(data, actions) {
          return actions.order.create({
            purchase_units: [{"description":"1","amount":{"currency_code":"USD","value":199}}]
          });
        },

        onApprove: function(data, actions) {
          return actions.order.capture().then(function(orderData) {
            
                const datos = new FormData();
                datos.append('paquete_id', orderData.purchase_units[0].description);
                datos.append('pago_id', orderData.purchase_units[0].payments.captures[0].id);

                fetch('/finalizar-registro/pagar', {
                    method: 'POST',
                    body: datos
                })
                .then( respuesta => respuesta.json())
                .then(resultado => {
                    if(resultado.resultado) {
                        actions.redirect('http://localhost:3000/finalizar-registro/conferencias');
                    }
                })
            
          });
        },

        onError: function(err) {
          console.log(err);
        }
      }).render('#paypal-button-container');


      // Pase virtual
      paypal.Buttons({
        style: {
          shape: 'rect',
          color: 'blue',
          layout: 'vertical',
          label: 'pay',
        },

        createOrder: function(data, actions) {
          return actions.order.create({
            purchase_units: [{"description":"2","amount":{"currency_code":"USD","value":49}}]
          });
        },

        onApprove: function(data, actions) {
          return actions.order.capture().then(function(orderData) {

                const datos = new FormData();
                datos.append('paquete_id', orderData.purchase_units[0].description);
                datos.append('pago_id', orderData.purchase_units[0].payments.captures[0].id);

                fetch('/finalizar-registro/pagar', {
                    method: 'POST',
                    body: datos
                })
                .then( respuesta => respuesta.json())
                .then(resultado => {
                    if(resultado.resultado) {
                        actions.redirect('http://localhost:3000/finalizar-registro/conferencias');
                    }
                })
                
          });
        },

        onError: function(err) {
          console.log(err);
        }
      }).render('#paypal-button-container-virtual');

    }
    initPayPalButton();
  </script>