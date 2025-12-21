<?php


namespace Google\Service\GKEHub;

class SecurityPostureConfig extends \Google\Model
{
  
  public $mode;
  
  public $vulnerabilityMode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setVulnerabilityMode($vulnerabilityMode)
  {
    $this->vulnerabilityMode = $vulnerabilityMode;
  }
  
  public function getVulnerabilityMode()
  {
    return $this->vulnerabilityMode;
  }
}


class_alias(SecurityPostureConfig::class, 'Google_Service_GKEHub_SecurityPostureConfig');
