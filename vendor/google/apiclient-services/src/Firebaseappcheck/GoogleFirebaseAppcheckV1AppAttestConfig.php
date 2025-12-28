<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1AppAttestConfig extends \Google\Model
{
  
  public $name;
  
  public $tokenTtl;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleFirebaseAppcheckV1AppAttestConfig::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1AppAttestConfig');
