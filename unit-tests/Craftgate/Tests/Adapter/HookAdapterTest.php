<?php

namespace Craftgate\Tests\Adapter;

use Craftgate\Craftgate;
use Craftgate\Util\Signature;

class HookAdapterTest extends \TestCase
{
    const MERCHANT_HOOK_KEY = 'Aoh7tReTybO6wOjBmOJFFsOR53SBojEp';
    const VALID_SIGNATURE = '0wRB5XqWJxwwPbn5Z9TcbHh8EGYFufSYTsRMB74N094=';

    private function hookAdapter()
    {
        $craftgate = new Craftgate(array(
            'apiKey' => 'api-key',
            'secretKey' => 'secret-key',
            'baseUrl' => 'https://example.invalid',
        ));

        return $craftgate->hook();
    }

    private function webhookData()
    {
        return array(
            'eventType' => 'API_VERIFY_AND_AUTH',
            'eventTimestamp' => 1661521221,
            'status' => 'SUCCESS',
            'payloadId' => '584',
        );
    }

    public function test_should_verify_valid_signature()
    {
        $this->assertTrue($this->hookAdapter()->isWebhookVerified(self::MERCHANT_HOOK_KEY, self::VALID_SIGNATURE, $this->webhookData()));
    }

    public function test_should_reject_invalid_signature()
    {
        $adapter = $this->hookAdapter();

        $this->assertFalse($adapter->isWebhookVerified(self::MERCHANT_HOOK_KEY, '0wRB5XqWJxwwPbn5Z9TcbHh8EGYFufSYTsRMB74N095=', $this->webhookData()));
        $this->assertFalse($adapter->isWebhookVerified(self::MERCHANT_HOOK_KEY, '', $this->webhookData()));
        $this->assertFalse($adapter->isWebhookVerified(self::MERCHANT_HOOK_KEY, substr(self::VALID_SIGNATURE, 1), $this->webhookData()));
        $this->assertFalse($adapter->isWebhookVerified(self::MERCHANT_HOOK_KEY, true, $this->webhookData()));
        $this->assertFalse($adapter->isWebhookVerified(self::MERCHANT_HOOK_KEY, 0, $this->webhookData()));
    }

    public function test_should_reject_missing_arguments()
    {
        $adapter = $this->hookAdapter();

        $this->assertFalse($adapter->isWebhookVerified(null, self::VALID_SIGNATURE, $this->webhookData()));
        $this->assertFalse($adapter->isWebhookVerified(self::MERCHANT_HOOK_KEY, null, $this->webhookData()));
        $this->assertFalse($adapter->isWebhookVerified(self::MERCHANT_HOOK_KEY, self::VALID_SIGNATURE, null));
    }

    public function test_equals_compares_strings()
    {
        $this->assertTrue(Signature::equals('abc', 'abc'));
        $this->assertFalse(Signature::equals('abc', 'abd'));
        $this->assertFalse(Signature::equals('abc', 'ab'));
        $this->assertFalse(Signature::equals('abc', 'abcd'));
        $this->assertFalse(Signature::equals('abc', null));
    }
}
