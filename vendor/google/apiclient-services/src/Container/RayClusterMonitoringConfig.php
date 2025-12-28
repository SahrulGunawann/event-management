<?php


namespace Google\Service\Container;

class RayClusterMonitoringConfig extends \Google\Model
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


class_alias(RayClusterMonitoringConfig::class, 'Google_Service_Container_RayClusterMonitoringConfig');
