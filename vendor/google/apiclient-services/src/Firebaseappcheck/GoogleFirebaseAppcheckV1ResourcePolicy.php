<?php


namespace Google\Service\Firebaseappcheck;

class GoogleFirebaseAppcheckV1ResourcePolicy extends \Google\Model
{
  
  public const ENFORCEMENT_MODE_OFF = 'OFF';
  
  public const ENFORCEMENT_MODE_UNENFORCED = 'UNENFORCED';
  
  public const ENFORCEMENT_MODE_ENFORCED = 'ENFORCED';
  
  public $enforcementMode;
  
  public $etag;
  
  public $name;
  
  public $targetResource;
  
  public $updateTime;

  
  public function setEnforcementMode($enforcementMode)
  {
    $this->enforcementMode = $enforcementMode;
  }
  
  public function getEnforcementMode()
  {
    return $this->enforcementMode;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTargetResource($targetResource)
  {
    $this->targetResource = $targetResource;
  }
  
  public function getTargetResource()
  {
    return $this->targetResource;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleFirebaseAppcheckV1ResourcePolicy::class, 'Google_Service_Firebaseappcheck_GoogleFirebaseAppcheckV1ResourcePolicy');
