<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2KmsWrappedCryptoKey extends \Google\Model
{
  
  public $cryptoKeyName;
  
  public $wrappedKey;

  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
  
  public function setWrappedKey($wrappedKey)
  {
    $this->wrappedKey = $wrappedKey;
  }
  
  public function getWrappedKey()
  {
    return $this->wrappedKey;
  }
}


class_alias(GooglePrivacyDlpV2KmsWrappedCryptoKey::class, 'Google_Service_DLP_GooglePrivacyDlpV2KmsWrappedCryptoKey');
