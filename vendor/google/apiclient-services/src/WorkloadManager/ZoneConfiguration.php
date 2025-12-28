<?php


namespace Google\Service\WorkloadManager;

class ZoneConfiguration extends \Google\Model
{
  
  public $zone;

  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(ZoneConfiguration::class, 'Google_Service_WorkloadManager_ZoneConfiguration');
