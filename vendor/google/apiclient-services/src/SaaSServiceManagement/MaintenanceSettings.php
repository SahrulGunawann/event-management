<?php


namespace Google\Service\SaaSServiceManagement;

class MaintenanceSettings extends \Google\Model
{
  
  public $pinnedUntilTime;

  
  public function setPinnedUntilTime($pinnedUntilTime)
  {
    $this->pinnedUntilTime = $pinnedUntilTime;
  }
  
  public function getPinnedUntilTime()
  {
    return $this->pinnedUntilTime;
  }
}


class_alias(MaintenanceSettings::class, 'Google_Service_SaaSServiceManagement_MaintenanceSettings');
