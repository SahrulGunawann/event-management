<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2CryptoHashConfig extends \Google\Model
{
  protected $cryptoKeyType = GooglePrivacyDlpV2CryptoKey::class;
  protected $cryptoKeyDataType = '';

  
  public function setCryptoKey(GooglePrivacyDlpV2CryptoKey $cryptoKey)
  {
    $this->cryptoKey = $cryptoKey;
  }
  
  public function getCryptoKey()
  {
    return $this->cryptoKey;
  }
}


class_alias(GooglePrivacyDlpV2CryptoHashConfig::class, 'Google_Service_DLP_GooglePrivacyDlpV2CryptoHashConfig');
