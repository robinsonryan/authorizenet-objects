<?php

namespace Academe\AuthorizeNet\Request;

use Academe\AuthorizeNet\Auth\MerchantAuthentication;
use Academe\AuthorizeNet\Payment\OpaqueData;
use Academe\AuthorizeNet\Request\Collections\PaymentProfiles;
use Academe\AuthorizeNet\Request\Model\NameAddress;
use Academe\AuthorizeNet\Request\Model\PaymentProfile;
use Academe\AuthorizeNet\Request\Model\Profile;
use PHPUnit\Framework\TestCase;

class CreateCustomerProfileTest extends TestCase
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

    protected function getProfile()
    {
        $profile = new Profile();

        $paymentProfiles = new PaymentProfiles();
        $paymentProfiles->push($this->getPaymentProfile());

        return $profile
            ->withMerchantCustomerId('member-42')
            ->withDescription('Marketplace member')
            ->withEmail('buyer@example.com')
            ->withPaymentProfiles($paymentProfiles);
    }

    /**
     * The gateway validates JSON against an ordered XSD sequence, so this
     * asserts the exact body, key order included.
     */
    public function testSerialisesTheWholeMessage()
    {
        $request = new CreateCustomerProfile($this->getAuth(), $this->getProfile());

        $request = $request
            ->withRefId('ref-1')
            ->withValidationMode(CreateCustomerProfile::VALIDATION_MODE_TESTMODE);

        $this->assertSame(
            '{"createCustomerProfileRequest":{'
                . '"merchantAuthentication":{"name":"name","transactionKey":"key"},'
                . '"refId":"ref-1",'
                . '"profile":{'
                    . '"merchantCustomerId":"member-42",'
                    . '"description":"Marketplace member",'
                    . '"email":"buyer@example.com",'
                    . '"paymentProfiles":[{'
                        . '"customerType":"individual",'
                        . '"billTo":{"firstName":"Wyatt","lastName":"Earp"},'
                        . '"payment":{"opaqueData":{'
                            . '"dataDescriptor":"COMMON.ACCEPT.INAPP.PAYMENT",'
                            . '"dataValue":"abc123"'
                        . '}}'
                    . '}]'
                . '},'
                . '"validationMode":"testMode"'
            . '}}',
            json_encode($request)
        );
    }

    /**
     * The profile is the whole point of the message; it must not be silently
     * dropped just because the constructor named it "customerProfile".
     */
    public function testProfileIsAlwaysPresent()
    {
        $request = new CreateCustomerProfile($this->getAuth(), $this->getProfile());

        $data = $request->toData(true);

        $this->assertArrayHasKey('profile', $data['createCustomerProfileRequest']);
        $this->assertSame(
            'member-42',
            $data['createCustomerProfileRequest']['profile']['merchantCustomerId']
        );
    }

    public function testOptionalFieldsAreOmitted()
    {
        $request = new CreateCustomerProfile($this->getAuth(), $this->getProfile());

        $message = $request->toData(true)['createCustomerProfileRequest'];

        $this->assertArrayNotHasKey('refId', $message);
        $this->assertArrayNotHasKey('validationMode', $message);
    }

    public function testValidationModeIsChecked()
    {
        $request = new CreateCustomerProfile($this->getAuth(), $this->getProfile());

        $this->expectException(\InvalidArgumentException::class);

        $request->withValidationMode('whenever');
    }

    /**
     * Authorize.Net rejects a customer profile that identifies nobody.
     */
    public function testProfileNeedsSomethingToIdentifyTheCustomer()
    {
        $profile = new Profile();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('At least one of merchantCustomerId, description and email');

        $profile->jsonSerialize();
    }

    /**
     * Any one of the three identifiers is enough - including email on its own,
     * which used to raise a BadMethodCallException.
     */
    public function testEmailAloneIdentifiesTheCustomer()
    {
        $profile = (new Profile())->withEmail('buyer@example.com');

        $this->assertSame(
            ['email' => 'buyer@example.com'],
            $profile->jsonSerialize()
        );
    }

    public function testDescriptionAloneIdentifiesTheCustomer()
    {
        $profile = (new Profile())->withDescription('Marketplace member');

        $this->assertSame(
            ['description' => 'Marketplace member'],
            $profile->jsonSerialize()
        );
    }
}
