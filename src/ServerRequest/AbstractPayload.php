<?php

namespace Academe\AuthorizeNet\ServerRequest;

/**
 * The payload detail of a notification sent by a webhook.
 */

use Academe\AuthorizeNet\Response\HasDataTrait;
use Academe\AuthorizeNet\AbstractModel;

// This may end up being an interface and a trait, used to
// extend the non-notification response nodels.
// Or maybe the payloads are simple enough to extend them
// from a simple abstract.

abstract class AbstractPayload extends AbstractModel
{
    use HasDataTrait;

    /**
     * The contents of the payload.
     */
    public const ENTITY_NAME_TRANSACTION = 'transaction';
    public const ENTITY_NAME_CUSTOMERPROFILE = 'customerProfile';
    public const ENTITY_NAME_CUSTOMERPAYMENTPROFILE = 'customerPaymentProfile';
    public const ENTITY_NAME_SUBSCRIPTION = 'subscription';

    /**
     * The original ID that the id represents.
     */
    public const ID_NAME_TRANSACTION = 'transId';
    public const ID_NAME_CUSTOMERPROFILE = 'customerProfileId';
    public const ID_NAME_CUSTOMERPAYMENTPROFILE = 'customerPaymentProfileId';
    public const ID_NAME_SUBSCRIPTION = 'subscriptionId';

    /**
     * Two properties shared by all payloads.
     */
    protected $entityName;
    protected $id;

    public function __construct($data)
    {
        $this->setData($data);

        $this->setEntityName($this->getDataValue('entityName'));
        $this->setId($this->getDataValue('id'));
    }

    public function setEntityName($value)
    {
        $this->entityName = $value;
    }

    public function setId($value)
    {
        $this->id = $value;
    }

    public function jsonSerialize(): mixed
    {
        $data = [
            'entityName' => $this->entityName,
            'id' => $this->id,
        ];

        return $data;
    }
}
