<?php


namespace Google\Service\CloudHealthcare;

class CryptoHashConfig extends \Google\Model
{
  
  public $cryptoKey;
  protected $kmsWrappedType = KmsWrappedCryptoKey::class;
  protected $kmsWrappedDataType = '';

  
  public function setCryptoKey($cryptoKey)
  {
    $this->cryptoKey = $cryptoKey;
  }
  
  public function getCryptoKey()
  {
    return $this->cryptoKey;
  }
  
  public function setKmsWrapped(KmsWrappedCryptoKey $kmsWrapped)
  {
    $this->kmsWrapped = $kmsWrapped;
  }
  
  public function getKmsWrapped()
  {
    return $this->kmsWrapped;
  }
}


class_alias(CryptoHashConfig::class, 'Google_Service_CloudHealthcare_CryptoHashConfig');
