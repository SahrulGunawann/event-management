<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1betaService extends \Google\Model
{
  
  public $enforcementMode;
  
  public $name;

  
  public function setEnforcementMode($enforcementMode)
  {
    $this->enforcementMode = $enforcementMode;
  }
  
  public function getEnforcementMode()
  {
    return $this->enforcementMode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleFirebaseAppcheckV1betaService::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1betaService');
