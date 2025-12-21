<?php


namespace Google\Service\Backupdr;

class RuleConfigInfo extends \Google\Model
{
  
  public const LAST_BACKUP_STATE_LAST_BACKUP_STATE_UNSPECIFIED = 'LAST_BACKUP_STATE_UNSPECIFIED';
  
  public const LAST_BACKUP_STATE_FIRST_BACKUP_PENDING = 'FIRST_BACKUP_PENDING';
  
  public const LAST_BACKUP_STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public const LAST_BACKUP_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const LAST_BACKUP_STATE_FAILED = 'FAILED';
  protected $lastBackupErrorType = Status::class;
  protected $lastBackupErrorDataType = '';
  
  public $lastBackupState;
  
  public $lastSuccessfulBackupConsistencyTime;
  
  public $ruleId;

  
  public function setLastBackupError(Status $lastBackupError)
  {
    $this->lastBackupError = $lastBackupError;
  }
  
  public function getLastBackupError()
  {
    return $this->lastBackupError;
  }
  
  public function setLastBackupState($lastBackupState)
  {
    $this->lastBackupState = $lastBackupState;
  }
  
  public function getLastBackupState()
  {
    return $this->lastBackupState;
  }
  
  public function setLastSuccessfulBackupConsistencyTime($lastSuccessfulBackupConsistencyTime)
  {
    $this->lastSuccessfulBackupConsistencyTime = $lastSuccessfulBackupConsistencyTime;
  }
  
  public function getLastSuccessfulBackupConsistencyTime()
  {
    return $this->lastSuccessfulBackupConsistencyTime;
  }
  
  public function setRuleId($ruleId)
  {
    $this->ruleId = $ruleId;
  }
  
  public function getRuleId()
  {
    return $this->ruleId;
  }
}


class_alias(RuleConfigInfo::class, 'Google_Service_Backupdr_RuleConfigInfo');
