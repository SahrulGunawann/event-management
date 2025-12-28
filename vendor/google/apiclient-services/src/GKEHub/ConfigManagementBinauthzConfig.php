<?php


namespace Google\Service\GKEHub;

class ConfigManagementBinauthzConfig extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(ConfigManagementBinauthzConfig::class, 'Google_Service_GKEHub_ConfigManagementBinauthzConfig');
