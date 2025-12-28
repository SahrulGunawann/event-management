<?php


namespace Google\Service\OracleDatabase;

class EncryptionKey extends \Google\Model
{
  
  public const PROVIDER_PROVIDER_UNSPECIFIED = 'PROVIDER_UNSPECIFIED';
  
  public const PROVIDER_GOOGLE_MANAGED = 'GOOGLE_MANAGED';
  
  public const PROVIDER_ORACLE_MANAGED = 'ORACLE_MANAGED';
  
  public $kmsKey;
  
  public $provider;

  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setProvider($provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
}


class_alias(EncryptionKey::class, 'Google_Service_OracleDatabase_EncryptionKey');
