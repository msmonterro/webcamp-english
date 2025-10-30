<main class="registration">
    <h2 class="registration__heading"><?php echo $title; ?></h2>
    <p class="registration__description">Choose your plan</p>

    <div class="packages__grid">
        <div class="package">
            <h3 class="package__name">Free Pass</h3>
            <ul class="package__list">
                <li class="package__item">Virtual Access to WebCamp</li>
            </ul>

            <p class="package__price">$0</p>

            <form method="POST" action="/complete-registration/free">
                <input class="packages__submit" type="submit" value="Free Registration">
            </form>
        </div>

        <div class="package">
            <h3 class="package__name">In-Person Pass</h3>
            <ul class="package__list">
                <li class="package__item">In-Person Access to WebCamp</li>
                <li class="package__item">2-Day Pass</li>
                <li class="package__item">Access to Workshops and Conferences</li>
                <li class="package__item">Access to Recordings</li>
                <li class="package__item">Event T-Shirt</li>
                <li class="package__item">Food & Drink</li>
            </ul>

            <p class="package__price">$199</p>

            <div id="smart-button-container">
                <div style="text-align: center;">
                    <div id="paypal-button-container"></div>
                </div>
            </div>
        </div>

        <div class="package">
            <h3 class="package__name">Virtual Pass</h3>
            <ul class="package__list">
                <li class="package__item">Virtual Access to WebCamp</li>
                <li class="package__item">2-Day Pass</li>
                <li class="package__item">Access to Workshops and Conferences</li>
                <li class="package__item">Access to Recordings</li>
            </ul>

            <p class="package__price">$49</p>

            <div id="smart-button-container">
                <div style="text-align: center;">
                    <div id="paypal-button-container-virtual"></div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- PayPal SDK (use your sandbox Client ID) -->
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
            
                const dataForm = new FormData();
                dataForm.append('package_id', orderData.purchase_units[0].description);
                dataForm.append('payment_id', orderData.purchase_units[0].payments.captures[0].id);

                fetch('/complete-registration/pay', {
                    method: 'POST',
                    body: dataForm
                })
                .then(response => response.json())
                .then(result => {
                    if(result.result) {
                        actions.redirect('http://localhost:3000/complete-registration/conferences');
                    }
                })
            
          });
        },

        onError: function(err) {
          console.log(err);
        }
      }).render('#paypal-button-container');


      // Virtual Pass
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

                const dataForm = new FormData();
                dataForm.append('package_id', orderData.purchase_units[0].description);
                dataForm.append('payment_id', orderData.purchase_units[0].payments.captures[0].id);

                fetch('/complete-registration/pay', {
                    method: 'POST',
                    body: dataForm
                })
                .then(response => response.json())
                .then(result => {
                    if(result.result) {
                        actions.redirect('http://localhost:3000/complete-registration/conferences');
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
