<?php


namespace Google\Service\Spanner;

class RestoreDatabaseMetadata extends \Google\Model
{
  
  public const SOURCE_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_BACKUP = 'BACKUP';
  protected $backupInfoType = BackupInfo::class;
  protected $backupInfoDataType = '';
  
  public $cancelTime;
  
  public $name;
  
  public $optimizeDatabaseOperationName;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';
  
  public $sourceType;

  
  public function setBackupInfo(BackupInfo $backupInfo)
  {
    $this->backupInfo = $backupInfo;
  }
  
  public function getBackupInfo()
  {
    return $this->backupInfo;
  }
  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptimizeDatabaseOperationName($optimizeDatabaseOperationName)
  {
    $this->optimizeDatabaseOperationName = $optimizeDatabaseOperationName;
  }
  
  public function getOptimizeDatabaseOperationName()
  {
    return $this->optimizeDatabaseOperationName;
  }
  
  public function setProgress(OperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setSourceType($sourceType)
  {
    $this->sourceType = $sourceType;
  }
  
  public function getSourceType()
  {
    return $this->sourceType;
  }
}


class_alias(RestoreDatabaseMetadata::class, 'Google_Service_Spanner_RestoreDatabaseMetadata');
