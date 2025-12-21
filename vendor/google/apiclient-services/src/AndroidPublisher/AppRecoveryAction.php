<?php


namespace Google\Service\AndroidPublisher;

class AppRecoveryAction extends \Google\Model
{
  
  public const STATUS_RECOVERY_STATUS_UNSPECIFIED = 'RECOVERY_STATUS_UNSPECIFIED';
  
  public const STATUS_RECOVERY_STATUS_ACTIVE = 'RECOVERY_STATUS_ACTIVE';
  
  public const STATUS_RECOVERY_STATUS_CANCELED = 'RECOVERY_STATUS_CANCELED';
  
  public const STATUS_RECOVERY_STATUS_DRAFT = 'RECOVERY_STATUS_DRAFT';
  
  public const STATUS_RECOVERY_STATUS_GENERATION_IN_PROGRESS = 'RECOVERY_STATUS_GENERATION_IN_PROGRESS';
  
  public const STATUS_RECOVERY_STATUS_GENERATION_FAILED = 'RECOVERY_STATUS_GENERATION_FAILED';
  
  public $appRecoveryId;
  
  public $cancelTime;
  
  public $createTime;
  
  public $deployTime;
  
  public $lastUpdateTime;
  protected $remoteInAppUpdateDataType = RemoteInAppUpdateData::class;
  protected $remoteInAppUpdateDataDataType = '';
  
  public $status;
  protected $targetingType = Targeting::class;
  protected $targetingDataType = '';

  
  public function setAppRecoveryId($appRecoveryId)
  {
    $this->appRecoveryId = $appRecoveryId;
  }
  
  public function getAppRecoveryId()
  {
    return $this->appRecoveryId;
  }
  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeployTime($deployTime)
  {
    $this->deployTime = $deployTime;
  }
  
  public function getDeployTime()
  {
    return $this->deployTime;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setRemoteInAppUpdateData(RemoteInAppUpdateData $remoteInAppUpdateData)
  {
    $this->remoteInAppUpdateData = $remoteInAppUpdateData;
  }
  
  public function getRemoteInAppUpdateData()
  {
    return $this->remoteInAppUpdateData;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargeting(Targeting $targeting)
  {
    $this->targeting = $targeting;
  }
  
  public function getTargeting()
  {
    return $this->targeting;
  }
}


class_alias(AppRecoveryAction::class, 'Google_Service_AndroidPublisher_AppRecoveryAction');
