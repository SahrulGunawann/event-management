<?php


namespace Google\Service\Container;

class SecurityPostureConfig extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_DISABLED = 'DISABLED';
  
  public const MODE_BASIC = 'BASIC';
  
  public const MODE_ENTERPRISE = 'ENTERPRISE';
  
  public const VULNERABILITY_MODE_VULNERABILITY_MODE_UNSPECIFIED = 'VULNERABILITY_MODE_UNSPECIFIED';
  
  public const VULNERABILITY_MODE_VULNERABILITY_DISABLED = 'VULNERABILITY_DISABLED';
  
  public const VULNERABILITY_MODE_VULNERABILITY_BASIC = 'VULNERABILITY_BASIC';
  
  public const VULNERABILITY_MODE_VULNERABILITY_ENTERPRISE = 'VULNERABILITY_ENTERPRISE';
  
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


class_alias(SecurityPostureConfig::class, 'Google_Service_Container_SecurityPostureConfig');
