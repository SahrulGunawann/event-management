<?php


namespace Google\Service\Container;

class RayClusterLoggingConfig extends \Google\Model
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


class_alias(RayClusterLoggingConfig::class, 'Google_Service_Container_RayClusterLoggingConfig');
