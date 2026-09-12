<?php

namespace Academe\AuthorizeNet\Request;

use Academe\AuthorizeNet\Auth\MerchantAuthentication;
use Academe\AuthorizeNet\Payment\OpaqueData;
use Academe\AuthorizeNet\Request\Model\NameAddress;
use Academe\AuthorizeNet\Request\Model\PaymentProfile;
use PHPUnit\Framework\TestCase;

class CreateCustomerPaymentProfileTest extends TestCase
{
    protected function getAuth()
    {
        return new MerchantAuthentication('name', 'key');
    }

    protected function getPaymentProfile()
    {
        $paymentProfile = new PaymentProfile();

        return $paymentProfile
            ->withCustomerType(PaymentProfile::CUSTOMER_TYPE_INDIVIDUAL)
            ->withBillTo(new NameAddress('Wyatt', 'Earp'))
            ->withPayment(new OpaqueData('COMMON.ACCEPT.INAPP.PAYMENT', 'abc123'));
    }

    /**
     * The gateway validates JSON against an ordered XSD sequence, so this
     * asserts the exact body, key order included.
     */
    public function testSerialisesTheWholeMessage()
    {
        $request = new CreateCustomerPaymentProfile($this->getAuth(), $this->getPaymentProfile());

        $request = $request
            ->withCustomerProfileId('1813304596')
            ->withValidationMode(CreateCustomerPaymentProfile::VALIDATION_MODE_LIVEMODE);

        $this->assertSame(
            '{"createCustomerPaymentProfileRequest":{'
                . '"merchantAuthentication":{"name":"name","transactionKey":"key"},'
                . '"customerProfileId":"1813304596",'
                . '"paymentProfile":{'
                    . '"customerType":"individual",'
                    . '"billTo":{"firstName":"Wyatt","lastName":"Earp"},'
                    . '"payment":{"opaqueData":{'
                        . '"dataDescriptor":"COMMON.ACCEPT.INAPP.PAYMENT",'
                        . '"dataValue":"abc123"'
                    . '}}'
                . '},'
                . '"validationMode":"liveMode"'
            . '}}',
            json_encode($request)
        );
    }

    /**
     * The payment profile is the whole point of the message; the constructor
     * used to accept it and throw it away.
     */
    public function testConstructorKeepsThePaymentProfile()
    {
        $request = new CreateCustomerPaymentProfile($this->getAuth(), $this->getPaymentProfile());

        $message = $request->toData(true)['createCustomerPaymentProfileRequest'];

        $this->assertArrayHasKey('paymentProfile', $message);
        $this->assertSame(
            'COMMON.ACCEPT.INAPP.PAYMENT',
            $message['paymentProfile']['payment']['opaqueData']['dataDescriptor']
        );
    }

    /**
     * The stored-card block uses customerType, not the customer block's type.
     */
    public function testCustomerTypeUsesItsSchemaName()
    {
        $paymentProfile = $this->getPaymentProfile()->jsonSerialize();

        $this->assertArrayHasKey('customerType', $paymentProfile);
        $this->assertArrayNotHasKey('type', $paymentProfile);
    }

    /**
     * defaultPaymentProfile is a boolean; treating it as a model was a fatal.
     */
    public function testDefaultPaymentProfileIsABoolean()
    {
        $paymentProfile = $this->getPaymentProfile()
            ->withDefaultPaymentProfile(true)
            ->jsonSerialize();

        $this->assertTrue($paymentProfile['defaultPaymentProfile']);

        $paymentProfile = $this->getPaymentProfile()
            ->withDefaultPaymentProfile(false)
            ->jsonSerialize();

        $this->assertFalse($paymentProfile['defaultPaymentProfile']);
    }

    /**
     * The other face of PaymentProfile: naming a stored card to charge.
     */
    public function testExistingProfileIsIdentifiedById()
    {
        $paymentProfile = (new PaymentProfile())
            ->withPaymentProfileId('1808385777')
            ->withCardCode('123');

        $this->assertSame(
            ['paymentProfileId' => '1808385777', 'cardCode' => '123'],
            $paymentProfile->jsonSerialize()
        );
    }
}
