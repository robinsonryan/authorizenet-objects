<?php

namespace Academe\AuthorizeNet\Response\Model;

use PHPUnit\Framework\TestCase;

class TransactionResponseTest extends TestCase
{
    protected function getResponse()
    {
        return new TransactionResponse([
            'responseCode' => '1',
            'authCode' => 'HH5414',
            'transId' => '60157096869',
            // The gateway spells this with a capital ID in transactionResponse,
            // and with a lowercase d in requests.
            'refTransID' => '60157096800',
            'accountNumber' => 'XXXX1111',
            'accountType' => 'Visa',
        ]);
    }

    public function testReadsTheCoreFields()
    {
        $response = $this->getResponse();

        $this->assertSame('1', $response->getResponseCode());
        $this->assertSame('HH5414', $response->getAuthCode());
        $this->assertSame('60157096869', $response->getTransId());
        $this->assertSame('XXXX1111', $response->getAccountNumber());
    }

    /**
     * The reference to the original transaction, needed to match a refund or
     * void back to its purchase. It used to land on an undeclared property,
     * so it always read back as null.
     */
    public function testRefTransIdIsReadable()
    {
        $this->assertSame('60157096800', $this->getResponse()->getRefTransID());
    }

    public function testRefTransIdSurvivesTheDataRoundTrip()
    {
        $this->assertSame(
            '60157096800',
            $this->getResponse()->toData(true)['refTransID']
        );
    }

    /**
     * PHP 8.2 deprecated dynamic properties; every value the constructor reads
     * must land on a declared one.
     */
    public function testCreatesNoDynamicProperties()
    {
        $declared = array_map(
            function ($property) {
                return $property->getName();
            },
            (new \ReflectionClass(TransactionResponse::class))->getProperties()
        );

        foreach ((new \ReflectionObject($this->getResponse()))->getProperties() as $property) {
            $this->assertContains(
                $property->getName(),
                $declared,
                sprintf('$%s is a dynamic property.', $property->getName())
            );
        }
    }
}
