<?php


namespace Google\Service\Container;

class PrivateClusterMasterGlobalAccessConfig extends \Google\Model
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


class_alias(PrivateClusterMasterGlobalAccessConfig::class, 'Google_Service_Container_PrivateClusterMasterGlobalAccessConfig');
