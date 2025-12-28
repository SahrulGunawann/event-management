<?php


namespace Google\Service\Directory;

class OsUpdateStatus extends \Google\Model
{
  
  public const STATE_updateStateUnspecified = 'updateStateUnspecified';
  
  public const STATE_updateStateNotStarted = 'updateStateNotStarted';
  
  public const STATE_updateStateDownloadInProgress = 'updateStateDownloadInProgress';
  
  public const STATE_updateStateNeedReboot = 'updateStateNeedReboot';
  
  public $rebootTime;
  
  public $state;
  
  public $targetKioskAppVersion;
  
  public $targetOsVersion;
  
  public $updateCheckTime;
  
  public $updateTime;

  
  public function setRebootTime($rebootTime)
  {
    $this->rebootTime = $rebootTime;
  }
  
  public function getRebootTime()
  {
    return $this->rebootTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetKioskAppVersion($targetKioskAppVersion)
  {
    $this->targetKioskAppVersion = $targetKioskAppVersion;
  }
  
  public function getTargetKioskAppVersion()
  {
    return $this->targetKioskAppVersion;
  }
  
  public function setTargetOsVersion($targetOsVersion)
  {
    $this->targetOsVersion = $targetOsVersion;
  }
  
  public function getTargetOsVersion()
  {
    return $this->targetOsVersion;
  }
  
  public function setUpdateCheckTime($updateCheckTime)
  {
    $this->updateCheckTime = $updateCheckTime;
  }
  
  public function getUpdateCheckTime()
  {
    return $this->updateCheckTime;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(OsUpdateStatus::class, 'Google_Service_Directory_OsUpdateStatus');
