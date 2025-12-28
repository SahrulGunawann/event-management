<?php


namespace Google\Service\Directory;

class BatchChangeChromeOsDeviceStatusRequest extends \Google\Collection
{
  
  public const CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_UNSPECIFIED = 'CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_UNSPECIFIED';
  
  public const CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_DEPROVISION = 'CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_DEPROVISION';
  
  public const CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_DISABLE = 'CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_DISABLE';
  
  public const CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_REENABLE = 'CHANGE_CHROME_OS_DEVICE_STATUS_ACTION_REENABLE';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_UNSPECIFIED = 'DEPROVISION_REASON_UNSPECIFIED';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_SAME_MODEL_REPLACEMENT = 'DEPROVISION_REASON_SAME_MODEL_REPLACEMENT';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_UPGRADE = 'DEPROVISION_REASON_UPGRADE';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_DOMAIN_MOVE = 'DEPROVISION_REASON_DOMAIN_MOVE';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_SERVICE_EXPIRATION = 'DEPROVISION_REASON_SERVICE_EXPIRATION';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_OTHER = 'DEPROVISION_REASON_OTHER';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_DIFFERENT_MODEL_REPLACEMENT = 'DEPROVISION_REASON_DIFFERENT_MODEL_REPLACEMENT';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_RETIRING_DEVICE = 'DEPROVISION_REASON_RETIRING_DEVICE';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_UPGRADE_TRANSFER = 'DEPROVISION_REASON_UPGRADE_TRANSFER';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_NOT_REQUIRED = 'DEPROVISION_REASON_NOT_REQUIRED';
  
  public const DEPROVISION_REASON_DEPROVISION_REASON_REPAIR_CENTER = 'DEPROVISION_REASON_REPAIR_CENTER';
  protected $collection_key = 'deviceIds';
  
  public $changeChromeOsDeviceStatusAction;
  
  public $deprovisionReason;
  
  public $deviceIds;

  
  public function setChangeChromeOsDeviceStatusAction($changeChromeOsDeviceStatusAction)
  {
    $this->changeChromeOsDeviceStatusAction = $changeChromeOsDeviceStatusAction;
  }
  
  public function getChangeChromeOsDeviceStatusAction()
  {
    return $this->changeChromeOsDeviceStatusAction;
  }
  
  public function setDeprovisionReason($deprovisionReason)
  {
    $this->deprovisionReason = $deprovisionReason;
  }
  
  public function getDeprovisionReason()
  {
    return $this->deprovisionReason;
  }
  
  public function setDeviceIds($deviceIds)
  {
    $this->deviceIds = $deviceIds;
  }
  
  public function getDeviceIds()
  {
    return $this->deviceIds;
  }
}


class_alias(BatchChangeChromeOsDeviceStatusRequest::class, 'Google_Service_Directory_BatchChangeChromeOsDeviceStatusRequest');
