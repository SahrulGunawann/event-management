<?php


namespace Google\Service\DisplayVideo;

class InventorySourceVideoCreativeConfig extends \Google\Model
{
  
  public $duration;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
}


class_alias(InventorySourceVideoCreativeConfig::class, 'Google_Service_DisplayVideo_InventorySourceVideoCreativeConfig');
