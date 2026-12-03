<?php

namespace Craftgate\Util;

use Craftgate\CraftgateOptions;

class Signature
{
    public static function generate(CraftgateOptions $options, $path, $randomString, $request)
    {
        $hash = $options->getBaseUrl() . urldecode($path)
            . $options->getApiKey() . $options->getSecretKey()
            . $randomString . ($request ? json_encode($request) : '');

        return base64_encode(hash('sha256', $hash, true));
    }

    public static function generateHash($hashString)
    {
        return hash('sha256', $hashString, false);
    }

    public static function generateWebhookSignature($merchantHookKey, $hashString)
    {
        return base64_encode(hash_hmac('sha256', $hashString, $merchantHookKey, true));
    }

    /**
     * Compares two strings in constant time with respect to the known string.
     * Falls back to a manual comparison on PHP versions older than 5.6, which lack hash_equals.
     */
    public static function equals($knownString, $userString)
    {
        if (!is_string($knownString) || !is_string($userString)) {
            return false;
        }

        if (function_exists('hash_equals')) {
            return hash_equals($knownString, $userString);
        }

        $knownLength = strlen($knownString);
        $userLength = strlen($userString);
        $diff = $knownLength ^ $userLength;
        for ($i = 0; $i < $knownLength; $i++) {
            $diff |= ord($knownString[$i]) ^ ($i < $userLength ? ord($userString[$i]) : 0);
        }

        return $diff === 0;
    }
}
