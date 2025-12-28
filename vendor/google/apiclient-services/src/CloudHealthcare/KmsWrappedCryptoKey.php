<?php


namespace Google\Service\CloudHealthcare;

class KmsWrappedCryptoKey extends \Google\Model
{
  
  public $cryptoKey;
  
  public $wrappedKey;

  
  public function setCryptoKey($cryptoKey)
  {
    $this->cryptoKey = $cryptoKey;
  }
  
  public function getCryptoKey()
  {
    return $this->cryptoKey;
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


class_alias(KmsWrappedCryptoKey::class, 'Google_Service_CloudHealthcare_KmsWrappedCryptoKey');
