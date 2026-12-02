<?php

namespace Craftgate\Adapter;

use Craftgate\Util\Signature;

class HookAdapter extends BaseAdapter
{

    public function isWebhookVerified($merchantHookKey, $incomingSignature, $webhookData)
    {
        if ($merchantHookKey === null || !is_string($incomingSignature) || $webhookData === null) {
            return false;
        }

        $hashString = $webhookData["eventType"] . $webhookData["eventTimestamp"] . $webhookData["status"] . $webhookData["payloadId"];
        $signature = Signature::generateWebhookSignature($merchantHookKey, $hashString);

        // Constant time comparison so the signature cannot be guessed by measuring response times.
        return Signature::equals($signature, $incomingSignature);
    }
}
