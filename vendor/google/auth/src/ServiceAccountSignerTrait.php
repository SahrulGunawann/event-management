<?php


namespace Google\Auth;

use phpseclib3\Crypt\PublicKeyLoader;
use phpseclib3\Crypt\RSA;


trait ServiceAccountSignerTrait
{
    
    public function signBlob($stringToSign, $forceOpenssl = false)
    {
        $privateKey = $this->auth->getSigningKey();

        $signedString = '';
        if (class_exists(phpseclib3\Crypt\RSA::class) && !$forceOpenssl) {
            $key = PublicKeyLoader::load($privateKey);
            $rsa = $key->withHash('sha256')->withPadding(RSA::SIGNATURE_PKCS1);

            $signedString = $rsa->sign($stringToSign);
        } elseif (extension_loaded('openssl')) {
            openssl_sign($stringToSign, $signedString, $privateKey, 'sha256WithRSAEncryption');
        } else {
            
            throw new \RuntimeException('OpenSSL is not installed.');
        }
        

        return base64_encode($signedString);
    }
}
