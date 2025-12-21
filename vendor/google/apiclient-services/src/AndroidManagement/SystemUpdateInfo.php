<?php


namespace Google\Service\AndroidManagement;

class SystemUpdateInfo extends \Google\Model
{
  
  public const UPDATE_STATUS_UPDATE_STATUS_UNKNOWN = 'UPDATE_STATUS_UNKNOWN';
  
  public const UPDATE_STATUS_UP_TO_DATE = 'UP_TO_DATE';
  
  public const UPDATE_STATUS_UNKNOWN_UPDATE_AVAILABLE = 'UNKNOWN_UPDATE_AVAILABLE';
  
  public const UPDATE_STATUS_SECURITY_UPDATE_AVAILABLE = 'SECURITY_UPDATE_AVAILABLE';
  
  public const UPDATE_STATUS_OS_UPDATE_AVAILABLE = 'OS_UPDATE_AVAILABLE';
  
  public $updateReceivedTime;
  
  public $updateStatus;

  
  public function setUpdateReceivedTime($updateReceivedTime)
  {
    $this->updateReceivedTime = $updateReceivedTime;
  }
  
  public function getUpdateReceivedTime()
  {
    return $this->updateReceivedTime;
  }
  
  public function setUpdateStatus($updateStatus)
  {
    $this->updateStatus = $updateStatus;
  }
  
  public function getUpdateStatus()
  {
    return $this->updateStatus;
  }
}


class_alias(SystemUpdateInfo::class, 'Google_Service_AndroidManagement_SystemUpdateInfo');
