<?php


namespace Google\Service\BigtableAdmin;

class RestoreTableMetadata extends \Google\Model
{
  
  public const SOURCE_TYPE_RESTORE_SOURCE_TYPE_UNSPECIFIED = 'RESTORE_SOURCE_TYPE_UNSPECIFIED';
  
  public const SOURCE_TYPE_BACKUP = 'BACKUP';
  protected $backupInfoType = BackupInfo::class;
  protected $backupInfoDataType = '';
  
  public $name;
  
  public $optimizeTableOperationName;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOptimizeTableOperationName($optimizeTableOperationName)
  {
    $this->optimizeTableOperationName = $optimizeTableOperationName;
  }
  
  public function getOptimizeTableOperationName()
  {
    return $this->optimizeTableOperationName;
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


class_alias(RestoreTableMetadata::class, 'Google_Service_BigtableAdmin_RestoreTableMetadata');
