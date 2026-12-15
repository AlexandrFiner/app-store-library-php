<?php

namespace AppStoreLibrary\Responses\ServerApi;

use AppStoreLibrary\Responses\BaseResponse;
use Carbon\Carbon;
use Psr\Http\Message\ResponseInterface;

/**
 * A response that indicates whether an individual renewal-date extension succeeded, and related details.
 * @link https://developer.apple.com/documentation/appstoreserverapi/extendrenewaldateresponse
 */
class ExtendRenewalDateResponse extends BaseResponse
{
    protected ?Carbon $effectiveDate;
    protected ?string $originalTransactionId;
    protected bool $success;
    protected ?string $webOrderLineItemId;

    public function __construct(ResponseInterface $response)
    {
        parent::__construct($response);
        $properties = $this->getContent();
        $this->effectiveDate = isset($properties['effectiveDate'])
            ? Carbon::createFromTimestampMs($properties['effectiveDate'])
            : null;
        $this->originalTransactionId = $properties['originalTransactionId'] ?? null;
        $this->success = (bool)($properties['success'] ?? false);
        $this->webOrderLineItemId = $properties['webOrderLineItemId'] ?? null;
    }

    /**
     * The new subscription expiration date of a successful extension
     */
    public function getEffectiveDate(): ?Carbon
    {
        return $this->effectiveDate;
    }

    public function getOriginalTransactionId(): ?string
    {
        return $this->originalTransactionId;
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getWebOrderLineItemId(): ?string
    {
        return $this->webOrderLineItemId;
    }
}
