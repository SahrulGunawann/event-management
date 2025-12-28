<?php


namespace Google\Service\AndroidManagement;

class RequestDeviceInfoStatus extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_SUCCEEDED = 'SUCCEEDED';
  
  public const STATUS_PENDING_USER_ACTION = 'PENDING_USER_ACTION';
  
  public const STATUS_USER_DECLINED = 'USER_DECLINED';
  
  public const STATUS_UNSUPPORTED = 'UNSUPPORTED';
  protected $eidInfoType = EidInfo::class;
  protected $eidInfoDataType = '';
  
  public $status;

  
  public function setEidInfo(EidInfo $eidInfo)
  {
    $this->eidInfo = $eidInfo;
  }
  
  public function getEidInfo()
  {
    return $this->eidInfo;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(RequestDeviceInfoStatus::class, 'Google_Service_AndroidManagement_RequestDeviceInfoStatus');
