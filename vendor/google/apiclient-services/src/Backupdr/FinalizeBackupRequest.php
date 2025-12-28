<?php


namespace Google\Service\Backupdr;

class FinalizeBackupRequest extends \Google\Model
{
  
  public $backupId;
  
  public $consistencyTime;
  
  public $description;
  
  public $recoveryRangeEndTime;
  
  public $recoveryRangeStartTime;
  
  public $requestId;
  
  public $retentionDuration;

  
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  
  public function getBackupId()
  {
    return $this->backupId;
  }
  
  public function setConsistencyTime($consistencyTime)
  {
    $this->consistencyTime = $consistencyTime;
  }
  
  public function getConsistencyTime()
  {
    return $this->consistencyTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setRecoveryRangeEndTime($recoveryRangeEndTime)
  {
    $this->recoveryRangeEndTime = $recoveryRangeEndTime;
  }
  
  public function getRecoveryRangeEndTime()
  {
    return $this->recoveryRangeEndTime;
  }
  
  public function setRecoveryRangeStartTime($recoveryRangeStartTime)
  {
    $this->recoveryRangeStartTime = $recoveryRangeStartTime;
  }
  
  public function getRecoveryRangeStartTime()
  {
    return $this->recoveryRangeStartTime;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setRetentionDuration($retentionDuration)
  {
    $this->retentionDuration = $retentionDuration;
  }
  
  public function getRetentionDuration()
  {
    return $this->retentionDuration;
  }
}


class_alias(FinalizeBackupRequest::class, 'Google_Service_Backupdr_FinalizeBackupRequest');
