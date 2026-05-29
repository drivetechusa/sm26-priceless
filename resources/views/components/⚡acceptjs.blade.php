<?php

use Livewire\Component;

new class extends Component
{
    public $url = 'https://jstest.authorize.net/v1/Accept.js';
    public $opaqueData;
    public $dataDescriptor;
    public $dataValue;
    public $clientKey;
    public $apiLoginID;
    public $sandbox;
    public $transaction_key;
    public $testing;

    public function mount()
    {
        if (config('authorizenet.sandbox')) {
            $this->clientKey = config('authorizenet.sandbox_public_client_key');
            $this->apiLoginID = config('authorizenet.sandbox_api_login_id');
            $this->url = "https://jstest.authorize.net/v1/Accept.js";
            $this->transaction_key = config('authorizenet.sandbox_transaction_key');
        } else {
            $this->clientKey = config('authorizenet.public_client_key');
            $this->apiLoginID = config('authorizenet.api_login_id');
            $this->url = "https://js.authorize.net/v1/Accept.js";
            $this->transaction_key = config('authorizenet.transaction_key');
        }
        $this->testing = config('authorizenet.sandbox');
    }

    public function process()
    {
        //dump('process method entered');
        $this->dispatch('opaqueDataObtained', dataDescriptor: $this->dataDescriptor, dataValue: $this->dataValue);
    }
};
?>

<div class="flex flex-col gap-4 max-w-xl mx-auto">
    <div><flux:input name="cardNumber" id="cardNumber" label="Card Number"/></div>
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <flux:input name="exp" id="exp" mask="99/9999" placeholder="MM/YYYY" label="Expiration Date"/>
        <flux:input name="cardCode" id="cardCode" label="Card Code"/>
        <flux:input name="zip" id="zip" mask="99999" placeholder="99999" label="Card Zip Code"/>
    </div>


    <!-- Submit Button -->
    <div class="flex justify-end">
        <flux:button wire:click="$js.paymentDataToAnet" variant="primary" >
            Submit Payment
        </flux:button>
    </div>
</div>

@assets
<script src="{{ $this->url }}"></script>
@endassets

<script>
    $js('paymentDataToAnet', () => {
        sendPaymentDataToAnet();
    })

    function sendPaymentDataToAnet() {
        console.log('sendPaymentDataToAnet entered');
        // Set up authorisation to access the gateway.
        var authData = {};
        authData.clientKey = $wire.clientKey;
        authData.apiLoginID = $wire.apiLoginID;

        console.log(authData);

        // Capture the card details from the payment form.
        // The cardCode is the CVV.
        // You can include fullName and zip fields too, for added security.
        // You can pick up bank account fields in a similar way, if using
        // that payment method.
        var cardData = {};
        cardData.cardNumber = document.getElementById('cardNumber').value;
        cardData.month = document.getElementById('exp').value.substring(0,2);
        cardData.year = document.getElementById('exp').value.substring(3,7);
        cardData.cardCode = document.getElementById('cardCode').value;
        cardData.zip = document.getElementById('zip').value;

        console.log(cardData);

        // Now send the card data to the gateway for tokenisation.
        // The responseHandler function will handle the response.
        var secureData = {};
        secureData.authData = authData;
        secureData.cardData = cardData;

        Accept.dispatchData(secureData, responseHandler);
    }

    function responseHandler(response) {
        console.log('responseHandler entered');
        try {
            if (response.messages.resultCode === "Error") {
                var i = 0;
                while (i < response.messages.message.length) {
                    console.log(
                        response.messages.message[i].code + ": " +
                        response.messages.message[i].text
                    );
                    i = i + 1;
                }
            } else {
                //console.log('send to paymentFormUpdate');
                paymentFormUpdate(response.opaqueData);
            }
        } catch(e) {
            console.log(e);
        }

    }

    function paymentFormUpdate(opaqueData) {
        //console.log('paymentFormUpdate entered');
        $wire.dataDescriptor = opaqueData.dataDescriptor;
        $wire.dataValue = opaqueData.dataValue;
        console.log($wire.dataValue);
        //$wire.opaqueData = opaqueData;
        // document.getElementById("dataDescriptor").value = opaqueData.dataDescriptor;
        // document.getElementById("dataValue").value = opaqueData.dataValue;

        // $wire.cardNumber = "";
        // $wire.expMonth = "";
        // $wire.expYear = "";
        // $wire.cardCode = "";

        $wire.process();
    }
</script>
