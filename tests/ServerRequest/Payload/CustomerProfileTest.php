<?php

namespace Academe\AuthorizeNet\ServerRequest\Payload;

use Academe\AuthorizeNet\ServerRequest\Collections\CustomerPaymentProfiles;
use PHPUnit\Framework\TestCase;

class CustomerProfileTest extends TestCase
{
    protected function getPayload()
    {
        return new CustomerProfile([
            'entityName' => 'customerProfile',
            'id' => '1813304596',
            'merchantCustomerId' => 'member-42',
            'description' => 'Marketplace member',
            'paymentProfiles' => [
                ['id' => '1808385777', 'customerType' => 'individual'],
            ],
        ]);
    }

    public function testPaymentProfilesAreParsed()
    {
        $paymentProfiles = $this->getPayload()->getPaymentProfiles();

        $this->assertInstanceOf(CustomerPaymentProfiles::class, $paymentProfiles);
        $this->assertCount(1, $paymentProfiles);
        $this->assertSame('1808385777', $paymentProfiles->first()->id);
    }

    /**
     * The setter used to type-hint an undefined class and write to the wrong
     * property, so replacing the collection was a fatal.
     */
    public function testPaymentProfilesCanBeReplaced()
    {
        $replacement = new CustomerPaymentProfiles([
            ['id' => '1808385999', 'customerType' => 'business'],
        ]);

        $payload = $this->getPayload()->withPaymentProfiles($replacement);

        $this->assertSame($replacement, $payload->getPaymentProfiles());
        $this->assertSame('1808385999', $payload->getPaymentProfiles()->first()->id);
    }
}
