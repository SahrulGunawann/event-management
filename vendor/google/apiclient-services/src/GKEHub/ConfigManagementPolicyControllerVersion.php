<?php


namespace Google\Service\GKEHub;

class ConfigManagementPolicyControllerVersion extends \Google\Model
{
  
  public $version;

  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(ConfigManagementPolicyControllerVersion::class, 'Google_Service_GKEHub_ConfigManagementPolicyControllerVersion');
