<?php

namespace AppStoreLibrary\Tests\Unit\AppStoreServerApi;

use AppStoreLibrary\Clients\FakeClient;
use AppStoreLibrary\Enums\ServerApi\ErrorCodes;
use AppStoreLibrary\Enums\ServerApi\ExtendReasonCode;
use AppStoreLibrary\Enums\ServerNotifications\Environment;
use AppStoreLibrary\Exceptions\AppStoreServerApiException;
use AppStoreLibrary\Helpers\JWT;
use AppStoreLibrary\Requests\ExtendRenewalDateRequest;
use AppStoreLibrary\Sender;
use GuzzleHttp\RequestOptions;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class ExtendSubscriptionRenewalDateTest extends TestCase
{
    protected function setUp(): void
    {
        JWT::unsafeMode();
    }

    protected function tearDown(): void
    {
        JWT::unsafeMode(false);
        FakeClient::$responseBody = null;
        FakeClient::$responseStatusCode = null;
        FakeClient::$error = null;
    }

    public function testExtendsRenewalDate(): void
    {
        FakeClient::$responseBody = json_encode([
            'effectiveDate' => 1767225600000,
            'originalTransactionId' => '2000000000000001',
            'success' => true,
            'webOrderLineItemId' => '2000000000000003',
        ]);
        $sent = null;

        $result = $this->api()->extendSubscriptionRenewalDate(
            '2000000000000001',
            new ExtendRenewalDateRequest(7, ExtendReasonCode::ServiceIssueOrOutage, 'request-1'),
            function ($startedAt, RequestInterface $request, array $options) use (&$sent): void {
                $sent = [$request->getMethod(), (string)$request->getUri(), $options[RequestOptions::JSON]];
            },
        );

        $this->assertSame([
            'PUT',
            '/inApps/v1/subscriptions/extend/2000000000000001',
            ['extendByDays' => 7, 'extendReasonCode' => 3, 'requestIdentifier' => 'request-1'],
        ], $sent);
        $this->assertTrue($result->isSuccess());
        $this->assertSame('2026-01-01T00:00:00+00:00', $result->getEffectiveDate()->toIso8601String());
        $this->assertSame('2000000000000001', $result->getOriginalTransactionId());
        $this->assertSame('2000000000000003', $result->getWebOrderLineItemId());
    }

    public function testThrowsAppStoreError(): void
    {
        FakeClient::$error = ErrorCodes::SubscriptionMaxExtensionError;
        FakeClient::$responseStatusCode = 403;

        $this->expectException(AppStoreServerApiException::class);
        $this->expectExceptionCode(ErrorCodes::SubscriptionMaxExtensionError->value);

        $this->api()->extendSubscriptionRenewalDate(
            '2000000000000001',
            new ExtendRenewalDateRequest(7, ExtendReasonCode::CustomerSatisfaction, 'request-1'),
        );
    }

    #[DataProvider('invalidRequests')]
    public function testRejectsInvalidRequest(int $days, string $requestIdentifier): void
    {
        $this->expectException(\Exception::class);

        new ExtendRenewalDateRequest($days, ExtendReasonCode::Undeclared, $requestIdentifier);
    }

    public static function invalidRequests(): array
    {
        return [
            'zero days' => [0, 'request-1'],
            'more than 90 days' => [91, 'request-1'],
            'empty request identifier' => [1, ''],
            'too long request identifier' => [1, str_repeat('a', 129)],
        ];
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
}
