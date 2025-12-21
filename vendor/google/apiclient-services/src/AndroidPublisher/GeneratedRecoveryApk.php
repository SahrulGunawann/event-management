<?php


namespace Google\Service\AndroidPublisher;

class GeneratedRecoveryApk extends \Google\Model
{
  
  public const RECOVERY_STATUS_RECOVERY_STATUS_UNSPECIFIED = 'RECOVERY_STATUS_UNSPECIFIED';
  
  public const RECOVERY_STATUS_RECOVERY_STATUS_ACTIVE = 'RECOVERY_STATUS_ACTIVE';
  
  public const RECOVERY_STATUS_RECOVERY_STATUS_CANCELED = 'RECOVERY_STATUS_CANCELED';
  
  public const RECOVERY_STATUS_RECOVERY_STATUS_DRAFT = 'RECOVERY_STATUS_DRAFT';
  
  public const RECOVERY_STATUS_RECOVERY_STATUS_GENERATION_IN_PROGRESS = 'RECOVERY_STATUS_GENERATION_IN_PROGRESS';
  
  public const RECOVERY_STATUS_RECOVERY_STATUS_GENERATION_FAILED = 'RECOVERY_STATUS_GENERATION_FAILED';
  
  public $downloadId;
  
  public $moduleName;
  
  public $recoveryId;
  
  public $recoveryStatus;

  
  public function setDownloadId($downloadId)
  {
    $this->downloadId = $downloadId;
  }
  
  public function getDownloadId()
  {
    return $this->downloadId;
  }
  
  public function setModuleName($moduleName)
  {
    $this->moduleName = $moduleName;
  }
  
  public function getModuleName()
  {
    return $this->moduleName;
  }
  
  public function setRecoveryId($recoveryId)
  {
    $this->recoveryId = $recoveryId;
  }
  
  public function getRecoveryId()
  {
    return $this->recoveryId;
  }
  
  public function setRecoveryStatus($recoveryStatus)
  {
    $this->recoveryStatus = $recoveryStatus;
  }
  
  public function getRecoveryStatus()
  {
    return $this->recoveryStatus;
  }
}


class_alias(GeneratedRecoveryApk::class, 'Google_Service_AndroidPublisher_GeneratedRecoveryApk');
