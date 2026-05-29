<?php

use App\Models\Payment;
use App\Models\Student;
use Flux\Flux;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Component;
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;

new #[Layout('layouts.student')]
class extends Component {
    public Student $student;
    public $dataDescriptor = '';
    public $dataValue = '';
    #[Validate('required|decimal:2')]
    public $amount;
    #[Validate('required')]
    public $remarks;

    public function mount($id)
    {
        $this->student = Student::find($id);
    }

    #[On('opaqueDataObtained')]
    public function processPayment($dataDescriptor, $dataValue)
    {
        $this->validate();
        $gateway = new AnetAPI\MerchantAuthenticationType;
        $testing = config('authorizenet.sandbox');

        if ($testing === false) {
            $gateway->setName(config('authorizenet.api_login_id'));
            $gateway->setTransactionKey(config('authorizenet.transaction_key'));
        } else {
            $gateway->setName(config('authorizenet.sandbox_api_login_id'));
            $gateway->setTransactionKey(config('authorizenet.sandbox_transaction_key'));
        }

        $refId = 'ref' . time();

        $opaqueData = new AnetAPI\OpaqueDataType;
        $opaqueData->setDataDescriptor($dataDescriptor);
        $opaqueData->setDataValue($dataValue);

        $paymentOne = new AnetAPI\PaymentType;
        $paymentOne->setOpaqueData($opaqueData);

        // Set the customer's Bill To address
        $customerAddress = new AnetAPI\CustomerAddressType;
        $customerAddress->setFirstName($this->student->firstname ?? '');
        $customerAddress->setLastName($this->student->lastname ?? '');

        // Set the customer's identifying information
        $customerData = new AnetAPI\CustomerDataType;
        $customerData->setType('individual');
        $customerData->setId($this->student->id);
        if ($testing === false) {
            $customerData->setEmail($this->student->notification_emails[0]);
        } else {
            $customerData->setEmail('jimbreen@drivetechusa.com');
        }

        // Create a TransactionRequestType object and add the previous objects to it
        $transactionRequestType = new AnetAPI\TransactionRequestType;
        $transactionRequestType->setTransactionType('authCaptureTransaction');
        $transactionRequestType->setAmount($this->amount);
        $transactionRequestType->setPayment($paymentOne);
        $transactionRequestType->setBillTo($customerAddress);
        $transactionRequestType->setCustomer($customerData);

        // Assemble the complete transaction request
        $request = new AnetAPI\CreateTransactionRequest;
        $request->setMerchantAuthentication($gateway);
        $request->setRefId($refId);
        $request->setTransactionRequest($transactionRequestType);

        // Create the controller and get the response
        $controller = new AnetController\CreateTransactionController($request);

        if ($testing === false) {
            $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::PRODUCTION);
        } else {
            $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);
        }

        $this->processResponse($response);
    }

    public function processResponse(AnetAPI\CreateTransactionResponse $response)
    {
        if ($response != null) {
            // Check if API request is successful
            if ($response->getMessages()->getResultCode() == 'Ok') {
                $transactionResponse = $response->getTransactionResponse();

                if ($transactionResponse != null && $transactionResponse->getMessages() != null) {
                    Flux::toast(heading: 'Payment Successful', text: 'Your payment was successfully processed!');
                    $this->enterPaymentDetails($transactionResponse);
                } else {
                    Flux::toast(heading: 'Payment Error', text: 'Error: ' . $transactionResponse->getErrors()[0]->getErrorText());
                }
            } else {
                $transactionResponse = $response->getTransactionResponse();
                if ($transactionResponse != null && $transactionResponse->getErrors() != null) {
                    Flux::toast(heading: 'Payment Error', text: 'Error: ' . $transactionResponse->getErrors()[0]->getErrorText());
                } else {
                    Flux::toast(heading: 'Payment Error', text: 'Error: ' . $response->getMessages()->getMessage()[0]->getText());
                }
            }
        } else {
            Flux::toast(heading: 'Payment Error', text: 'Error: No response was returned from the transaction.');
        }
    }

    public function enterPaymentDetails(AnetAPI\TransactionResponseType $response)
    {
        $payment = new Payment;
        $payment->student_id = $this->student->id;
        $payment->amount = $this->amount;
        $payment->date = now();
        $payment->type = 'Credit Card';
        $payment->auth_number = $response->getTransId();
        $payment->employee_id = 94;
        $payment->last_update = now();
        $payment->updated_by = 94;
        $payment->remarks = $this->remarks;
        $payment->last_four = substr($response->getAccountNumber(), -4);
        $payment->save();

        return redirect(route('students.show',['id' => $this->student->id]));
    }
};
?>

<div class="max-w-xl mx-auto">
    <flux:heading size="lg" class="mb-4">Make a Payment</flux:heading>
    <flux:subheading class="mb-6">
        Enter the amount you'd like to pay and your payment information below.
    </flux:subheading>

    <div class="space-y-6">
        <div class="max-w-xl mx-auto">
            <flux:input
                mask:dynamic="$money($input)"
                wire:model="amount"
                label="Payment Amount"
                placeholder="0.00"
            />
            <flux:select label="Reason" wire:model="remarks" placeholder="Select a reason...">
                <flux:select.option>Select a reason...</flux:select.option>
                <flux:select.option>Balance Payment</flux:select.option>
                <flux:select.option>Document Fee</flux:select.option>
                <flux:select.option>Course A Enrollment</flux:select.option>
                <flux:select.option>Course B Enrollment</flux:select.option>
                <flux:select.option>Course C Enrollment</flux:select.option>
                <flux:select.option>LxL Enrollment</flux:select.option>
                <flux:select.option>Road Test Enrollment</flux:select.option>
                <flux:select.option>Knowledge Test Enrollment</flux:select.option>
                <flux:select.option>Roper Evaluation</flux:select.option>
                <flux:select.option>LADS Hand Enrollment</flux:select.option>
                <flux:select.option>LADS Hand Training</flux:select.option>
                <flux:select.option>Point Reduction Enrollment</flux:select.option>
                <flux:select.option>SNS Fee</flux:select.option>
                <flux:select.option>Refund</flux:select.option>
            </flux:select>
        </div>

        <livewire:acceptjs/>
    </div>
</div>
