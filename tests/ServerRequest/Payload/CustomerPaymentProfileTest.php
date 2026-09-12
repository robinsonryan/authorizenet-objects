<?php

namespace Academe\AuthorizeNet\ServerRequest\Payload;

/**
 *
 */

use PHPUnit\Framework\TestCase;
use Academe\AuthorizeNet\Tests\Support\AssertsArraySubset;

class CustomerPaymentProfileTest extends TestCase
{
    use AssertsArraySubset;

    protected function setUp(): void
    {
    }

    public function testCreate()
    {
        $data = json_decode('{
            "customerProfileId": 394,
            "entityName": "customerPaymentProfile",
            "id": "694",
            "customerType": "business"
        }', true);

        $payload = new CustomerPaymentProfile($data);

        $this->assertSame(394, $payload->customerProfileId);
        $this->assertSame('694', $payload->id);

        // The ID represents the original customerPaymentProfileId, so this will be aliased.
        $this->assertSame('694', $payload->customerPaymentProfileId);

        $this->assertArraySubset($data, $payload->toData(true));
    }
}
