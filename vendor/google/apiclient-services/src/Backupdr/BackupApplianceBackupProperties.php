<?php


namespace Google\Service\Backupdr;

class BackupApplianceBackupProperties extends \Google\Model
{
  
  public $finalizeTime;
  
  public $generationId;
  
  public $recoveryRangeEndTime;
  
  public $recoveryRangeStartTime;

  
  public function setFinalizeTime($finalizeTime)
  {
    $this->finalizeTime = $finalizeTime;
  }
  
  public function getFinalizeTime()
  {
    return $this->finalizeTime;
  }
  
  public function setGenerationId($generationId)
  {
    $this->generationId = $generationId;
  }
  
  public function getGenerationId()
  {
    return $this->generationId;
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
}


class_alias(BackupApplianceBackupProperties::class, 'Google_Service_Backupdr_BackupApplianceBackupProperties');
