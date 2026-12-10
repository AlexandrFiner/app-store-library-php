<?php

namespace AppStoreLibrary\Tests\Unit\AppStoreServerApi;

use AppStoreLibrary\Clients\FakeClient;
use AppStoreLibrary\Enums\ServerApi\OrderLookupStatus;
use AppStoreLibrary\Enums\ServerNotifications\Environment;
use AppStoreLibrary\Helpers\JWT;
use AppStoreLibrary\Responses\ServerApi\OrderLookupResponse;
use AppStoreLibrary\Sender;
use Firebase\JWT\JWT as FirebaseJWT;
use PHPUnit\Framework\TestCase;

final class LookUpOrderIdTest extends TestCase
{
    protected function setUp(): void
    {
        JWT::unsafeMode();
    }

    protected function tearDown(): void
    {
        JWT::unsafeMode(false);
        FakeClient::$responseBody = null;
    }

    public function testParsesValidOrder(): void
    {
        FakeClient::$responseBody = json_encode([
            'status' => 0,
            'signedTransactions' => [
                self::jws(['transactionId' => '2000000000000002', 'originalTransactionId' => '2000000000000001']),
            ],
        ]);

        $result = $this->api()->lookUpOrderId('MTXXXXXXXX');

        $this->assertInstanceOf(OrderLookupResponse::class, $result);
        $this->assertSame(OrderLookupStatus::Valid, $result->getStatus());
        $this->assertCount(1, $result->getData());
        $this->assertSame('2000000000000001', $result->getData()[0]->originalTransactionId);
    }

    public function testParsesInvalidOrder(): void
    {
        FakeClient::$responseBody = json_encode(['status' => 1, 'signedTransactions' => []]);

        $result = $this->api()->lookUpOrderId('MTXXXXXXXX');

        $this->assertSame(OrderLookupStatus::Invalid, $result->getStatus());
        $this->assertSame([], $result->getData());
    }

    private function api(): Sender
    {
        return new Sender(
            FakeClient::class,
            Environment::Production,
            [
                'APPSTORE_CONNECT_ISSUER_ID' => 'issuer_id',
                'APPSTORE_CONNECT_BUNDLE_ID' => 'bundle_id',
                'APPSTORE_CONNECT_PRIVATE_KEY' => 'private_key',
                'APPSTORE_CONNECT_KEY_ID' => 'key_id',
            ],
        );
    }

    private static function jws(array $payload): string
    {
        return implode('.', array_map(
            fn(string $part) => FirebaseJWT::urlsafeB64Encode($part),
            [json_encode(['alg' => 'ES256']), json_encode($payload), 'signature'],
        ));
    }
}
