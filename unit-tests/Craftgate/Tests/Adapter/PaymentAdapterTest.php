<?php

namespace Craftgate\Tests\Adapter;

use Craftgate\Craftgate;

class PaymentAdapterTest extends \TestCase
{
    const CALLBACK_KEY = 'merchantThreeDsCallbackKeySndbox';
    const VALID_HASH = '1d3fa1e51fe7c350185c5a7f8c3ff513a991367b08c16a56f4ab9abeb738a1e1';

    private function paymentAdapter()
    {
        $craftgate = new Craftgate(array(
            'apiKey' => 'api-key',
            'secretKey' => 'secret-key',
            'baseUrl' => 'https://example.invalid',
        ));

        return $craftgate->payment();
    }

    private function params($hash)
    {
        $params = array(
            'paymentId' => '5',
            'conversationData' => 'conversation-data',
            'conversationId' => 'conversation-id',
            'status' => 'SUCCESS',
            'completeStatus' => 'WAITING',
        );
        if ($hash !== null) {
            $params['hash'] = $hash;
        }

        return $params;
    }

    public function test_should_verify_valid_3ds_callback_hash()
    {
        $this->assertTrue($this->paymentAdapter()->is3DSecureCallbackVerified(self::CALLBACK_KEY, $this->params(self::VALID_HASH)));
    }

    public function test_should_reject_invalid_3ds_callback_hash()
    {
        $adapter = $this->paymentAdapter();

        $this->assertFalse($adapter->is3DSecureCallbackVerified(self::CALLBACK_KEY, $this->params('1d3fa1e51fe7c350185c5a7f8c3ff513a991367b08c16a56f4ab9abeb738a1e2')));
        $this->assertFalse($adapter->is3DSecureCallbackVerified(self::CALLBACK_KEY, $this->params('')));
        $this->assertFalse($adapter->is3DSecureCallbackVerified(self::CALLBACK_KEY, $this->params(substr(self::VALID_HASH, 1))));
        $this->assertFalse($adapter->is3DSecureCallbackVerified(self::CALLBACK_KEY, $this->params(true)));
    }

    public function test_should_reject_missing_3ds_callback_arguments()
    {
        $adapter = $this->paymentAdapter();

        $this->assertFalse($adapter->is3DSecureCallbackVerified(self::CALLBACK_KEY, $this->params(null)));
        $this->assertFalse($adapter->is3DSecureCallbackVerified(null, $this->params(self::VALID_HASH)));
        $this->assertFalse($adapter->is3DSecureCallbackVerified(self::CALLBACK_KEY, null));
    }
}
