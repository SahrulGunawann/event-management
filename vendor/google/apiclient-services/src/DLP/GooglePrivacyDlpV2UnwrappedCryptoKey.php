<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2UnwrappedCryptoKey extends \Google\Model
{
  
  public $key;

  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
}


class_alias(GooglePrivacyDlpV2UnwrappedCryptoKey::class, 'Google_Service_DLP_GooglePrivacyDlpV2UnwrappedCryptoKey');
