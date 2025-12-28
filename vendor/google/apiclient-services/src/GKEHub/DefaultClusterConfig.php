<?php


namespace Google\Service\GKEHub;

class DefaultClusterConfig extends \Google\Model
{
  protected $binaryAuthorizationConfigType = BinaryAuthorizationConfig::class;
  protected $binaryAuthorizationConfigDataType = '';
  protected $securityPostureConfigType = SecurityPostureConfig::class;
  protected $securityPostureConfigDataType = '';

  
  public function setBinaryAuthorizationConfig(BinaryAuthorizationConfig $binaryAuthorizationConfig)
  {
    $this->binaryAuthorizationConfig = $binaryAuthorizationConfig;
  }
  
  public function getBinaryAuthorizationConfig()
  {
    return $this->binaryAuthorizationConfig;
  }
  
  public function setSecurityPostureConfig(SecurityPostureConfig $securityPostureConfig)
  {
    $this->securityPostureConfig = $securityPostureConfig;
  }
  
  public function getSecurityPostureConfig()
  {
    return $this->securityPostureConfig;
  }
}


class_alias(DefaultClusterConfig::class, 'Google_Service_GKEHub_DefaultClusterConfig');
