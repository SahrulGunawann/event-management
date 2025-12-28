<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaDeviceCheckConfig extends \Google\Model
{
  
  public $keyId;
  
  public $name;
  
  public $privateKey;
  
  public $privateKeySet;
  
  public $tokenTtl;

  
  public function setKeyId($keyId)
  {
    $this->keyId = $keyId;
  }
  
  public function getKeyId()
  {
    return $this->keyId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrivateKey($privateKey)
  {
    $this->privateKey = $privateKey;
  }
  
  public function getPrivateKey()
  {
    return $this->privateKey;
  }
  
  public function setPrivateKeySet($privateKeySet)
  {
    $this->privateKeySet = $privateKeySet;
  }
  
  public function getPrivateKeySet()
  {
    return $this->privateKeySet;
  }
  
  public function setTokenTtl($tokenTtl)
  {
    $this->tokenTtl = $tokenTtl;
  }
  
  public function getTokenTtl()
  {
    return $this->tokenTtl;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaDeviceCheckConfig::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaDeviceCheckConfig');
