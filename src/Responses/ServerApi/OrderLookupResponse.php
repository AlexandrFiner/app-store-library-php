<?php

namespace AppStoreLibrary\Responses\ServerApi;

use AppStoreLibrary\AppStoreObjects\ServerNotifications\JWSTransactionDecodedPayload;
use AppStoreLibrary\Enums\ServerApi\OrderLookupStatus;
use AppStoreLibrary\Responses\BaseResponse;
use Psr\Http\Message\ResponseInterface;

/**
 * A response that includes the order lookup status and an array of signed transactions for the in-app purchases in the order.
 * @link https://developer.apple.com/documentation/appstoreserverapi/orderlookupresponse
 */
class OrderLookupResponse extends BaseResponse
{
    protected ?OrderLookupStatus $status;
    /** @var JWSTransactionDecodedPayload[] */
    protected array $signedTransactions = [];

    public function __construct(ResponseInterface $response)
    {
        parent::__construct($response);
        $properties = $this->getContent();
        $this->status = OrderLookupStatus::tryFrom($properties['status'] ?? -1);
        foreach ($properties['signedTransactions'] ?? [] as $signedTransaction) {
            $this->signedTransactions[] = JWSTransactionDecodedPayload::fromJWS($signedTransaction);
        }
    }

    public function getStatus(): ?OrderLookupStatus
    {
        return $this->status;
    }

    /**
     * @return JWSTransactionDecodedPayload[]
     */
    public function getData(): array
    {
        return $this->signedTransactions;
    }
}
