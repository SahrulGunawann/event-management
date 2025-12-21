<?php


namespace Google\Service\AlertCenter;

class VaultAcceleratedDeletion extends \Google\Model
{
  
  public const ACTION_TYPE_VAULT_ACCELERATED_DELETION_ACTION_TYPE_UNSPECIFIED = 'VAULT_ACCELERATED_DELETION_ACTION_TYPE_UNSPECIFIED';
  
  public const ACTION_TYPE_VAULT_ACCELERATED_DELETION_ACTION_TYPE_CREATE = 'VAULT_ACCELERATED_DELETION_ACTION_TYPE_CREATE';
  
  public const ACTION_TYPE_VAULT_ACCELERATED_DELETION_ACTION_TYPE_CANCEL = 'VAULT_ACCELERATED_DELETION_ACTION_TYPE_CANCEL';
  
  public const APP_TYPE_VAULT_ACCELERATED_DELETION_APP_TYPE_UNSPECIFIED = 'VAULT_ACCELERATED_DELETION_APP_TYPE_UNSPECIFIED';
  
  public const APP_TYPE_VAULT_ACCELERATED_DELETION_APP_TYPE_GMAIL = 'VAULT_ACCELERATED_DELETION_APP_TYPE_GMAIL';
  
  public $actionType;
  
  public $appType;
  
  public $createTime;
  
  public $deletionRequestId;
  
  public $matterId;

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setAppType($appType)
  {
    $this->appType = $appType;
  }
  
  public function getAppType()
  {
    return $this->appType;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeletionRequestId($deletionRequestId)
  {
    $this->deletionRequestId = $deletionRequestId;
  }
  
  public function getDeletionRequestId()
  {
    return $this->deletionRequestId;
  }
  
  public function setMatterId($matterId)
  {
    $this->matterId = $matterId;
  }
  
  public function getMatterId()
  {
    return $this->matterId;
  }
}


class_alias(VaultAcceleratedDeletion::class, 'Google_Service_AlertCenter_VaultAcceleratedDeletion');
