<?php


namespace Google\Service\Backupdr;

class SetInternalStatusRequest extends \Google\Model
{
  
  public const BACKUP_CONFIG_STATE_BACKUP_CONFIG_STATE_UNSPECIFIED = 'BACKUP_CONFIG_STATE_UNSPECIFIED';
  
  public const BACKUP_CONFIG_STATE_ACTIVE = 'ACTIVE';
  
  public const BACKUP_CONFIG_STATE_PASSIVE = 'PASSIVE';
  
  public $backupConfigState;
  
  public $requestId;
  
  public $value;

  
  public function setBackupConfigState($backupConfigState)
  {
    $this->backupConfigState = $backupConfigState;
  }
  
  public function getBackupConfigState()
  {
    return $this->backupConfigState;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(SetInternalStatusRequest::class, 'Google_Service_Backupdr_SetInternalStatusRequest');
