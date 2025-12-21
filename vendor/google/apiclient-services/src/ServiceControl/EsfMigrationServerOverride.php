<?php


namespace Google\Service\ServiceControl;

class EsfMigrationServerOverride extends \Google\Model
{
  
  public $overrideMode;

  
  public function setOverrideMode($overrideMode)
  {
    $this->overrideMode = $overrideMode;
  }
  
  public function getOverrideMode()
  {
    return $this->overrideMode;
  }
}


class_alias(EsfMigrationServerOverride::class, 'Google_Service_ServiceControl_EsfMigrationServerOverride');
