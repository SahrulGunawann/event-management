<?php


namespace Google\Service\CloudRun;

class DomainMappingSpec extends \Google\Model
{
  
  public $certificateMode;
  
  public $forceOverride;
  
  public $routeName;

  
  public function setCertificateMode($certificateMode)
  {
    $this->certificateMode = $certificateMode;
  }
  
  public function getCertificateMode()
  {
    return $this->certificateMode;
  }
  
  public function setForceOverride($forceOverride)
  {
    $this->forceOverride = $forceOverride;
  }
  
  public function getForceOverride()
  {
    return $this->forceOverride;
  }
  
  public function setRouteName($routeName)
  {
    $this->routeName = $routeName;
  }
  
  public function getRouteName()
  {
    return $this->routeName;
  }
}


class_alias(DomainMappingSpec::class, 'Google_Service_CloudRun_DomainMappingSpec');
