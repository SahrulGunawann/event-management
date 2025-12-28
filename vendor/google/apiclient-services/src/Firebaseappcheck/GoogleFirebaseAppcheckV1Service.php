<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1Service extends \Google\Model
{
  
  public const ENFORCEMENT_MODE_OFF = 'OFF';
  
  public const ENFORCEMENT_MODE_UNENFORCED = 'UNENFORCED';
  
  public const ENFORCEMENT_MODE_ENFORCED = 'ENFORCED';
  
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


class_alias(GoogleFirebaseAppcheckV1Service::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1Service');
