<?php

namespace Academe\AuthorizeNet\Request;

/**
 *
 */

use Academe\AuthorizeNet\Auth\MerchantAuthentication;
use Academe\AuthorizeNet\Request\Model\Profile;

class CreateCustomerProfile extends AbstractRequest
{
    /**
     * How the card or bank details are validated when setting
     * up the payment profile.
     */
    public const VALIDATION_MODE_NONE = 'none';
    public const VALIDATION_MODE_TESTMODE = 'testMode';
    public const VALIDATION_MODE_LIVEMODE = 'liveMode';

    protected $refId;
    protected $profile;
    protected $validationMode;

    public function __construct(
        MerchantAuthentication $merchantAuthentication,
        Profile $customerProfile
    ) {
        parent::__construct($merchantAuthentication);

        $this->setProfile($customerProfile);
    }

    public function jsonSerialize(): mixed
    {
        $data = [];

        // Start with the authentication details.
        $data[$this->getMerchantAuthentication()->getObjectName()] = $this->getMerchantAuthentication();

        if ($this->hasRefId()) {
            $data['refId'] = $this->getRefId();
        }

        if ($this->hasProfile()) {
            $data['profile'] = $this->getProfile();
        }

        if ($this->hasValidationMode()) {
            $data['validationMode'] = $this->getValidationMode();
        }

        return [
            $this->getObjectName() => $data,
        ];
    }

    protected function setRefId($value)
    {
        $this->refId = $value;
    }

    protected function setProfile(Profile $value)
    {
        $this->profile = $value;
    }

    protected function setValidationMode($value)
    {
        $this->assertValueValidationMode($value);
        $this->validationMode = $value;
    }
}
