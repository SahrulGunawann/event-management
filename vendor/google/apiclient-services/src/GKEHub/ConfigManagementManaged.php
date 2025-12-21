<?php


namespace Google\Service\GKEHub;

class ConfigManagementManaged extends \Google\Model
{
  
  public $enabled;
  
  public $stopSyncing;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setStopSyncing($stopSyncing)
  {
    $this->stopSyncing = $stopSyncing;
  }
  
  public function getStopSyncing()
  {
    return $this->stopSyncing;
  }
}


class_alias(ConfigManagementManaged::class, 'Google_Service_GKEHub_ConfigManagementManaged');
