<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1OsUpdateStatus extends \Google\Model
{
  
  public const UPDATE_STATE_UPDATE_STATE_UNSPECIFIED = 'UPDATE_STATE_UNSPECIFIED';
  
  public const UPDATE_STATE_OS_IMAGE_DOWNLOAD_NOT_STARTED = 'OS_IMAGE_DOWNLOAD_NOT_STARTED';
  
  public const UPDATE_STATE_OS_IMAGE_DOWNLOAD_IN_PROGRESS = 'OS_IMAGE_DOWNLOAD_IN_PROGRESS';
  
  public const UPDATE_STATE_OS_UPDATE_NEED_REBOOT = 'OS_UPDATE_NEED_REBOOT';
  
  public $lastRebootTime;
  
  public $lastUpdateCheckTime;
  
  public $lastUpdateTime;
  
  public $newPlatformVersion;
  
  public $newRequestedPlatformVersion;
  
  public $updateState;

  
  public function setLastRebootTime($lastRebootTime)
  {
    $this->lastRebootTime = $lastRebootTime;
  }
  
  public function getLastRebootTime()
  {
    return $this->lastRebootTime;
  }
  
  public function setLastUpdateCheckTime($lastUpdateCheckTime)
  {
    $this->lastUpdateCheckTime = $lastUpdateCheckTime;
  }
  
  public function getLastUpdateCheckTime()
  {
    return $this->lastUpdateCheckTime;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setNewPlatformVersion($newPlatformVersion)
  {
    $this->newPlatformVersion = $newPlatformVersion;
  }
  
  public function getNewPlatformVersion()
  {
    return $this->newPlatformVersion;
  }
  
  public function setNewRequestedPlatformVersion($newRequestedPlatformVersion)
  {
    $this->newRequestedPlatformVersion = $newRequestedPlatformVersion;
  }
  
  public function getNewRequestedPlatformVersion()
  {
    return $this->newRequestedPlatformVersion;
  }
  
  public function setUpdateState($updateState)
  {
    $this->updateState = $updateState;
  }
  
  public function getUpdateState()
  {
    return $this->updateState;
  }
}


class_alias(GoogleChromeManagementV1OsUpdateStatus::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1OsUpdateStatus');
