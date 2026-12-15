<?php

namespace AppStoreLibrary\Requests;

use AppStoreLibrary\Enums\ServerApi\ExtendReasonCode;
use JetBrains\PhpStorm\ArrayShape;

/**
 * @link https://developer.apple.com/documentation/appstoreserverapi/extendrenewaldaterequest
 */
class ExtendRenewalDateRequest
{
    /**
     * @param  string  $requestIdentifier  Unique per extension; reuse the same value to resend after a timeout or error
     * @throws \Exception
     */
    public function __construct(
        private int $extendByDays,
        private ExtendReasonCode $extendReasonCode,
        private string $requestIdentifier,
    ) {
        if ($this->extendByDays < 1 || $this->extendByDays > 90) {
            throw new \Exception('Extend by days must be from 1 to 90');
        }
        if ($this->requestIdentifier === '' || strlen($this->requestIdentifier) > 128) {
            throw new \Exception('Request identifier must be from 1 to 128 characters');
        }
    }

    #[ArrayShape([
        'extendByDays' => 'int',
        'extendReasonCode' => 'int',
        'requestIdentifier' => 'string',
    ])]
    public function toResponse(): array
    {
        return [
            'extendByDays' => $this->extendByDays,
            'extendReasonCode' => $this->extendReasonCode->value,
            'requestIdentifier' => $this->requestIdentifier,
        ];
    }
}
