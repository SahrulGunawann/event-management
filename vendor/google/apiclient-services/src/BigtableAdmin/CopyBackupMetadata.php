<?php


namespace Google\Service\BigtableAdmin;

class CopyBackupMetadata extends \Google\Model
{
  
  public $name;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';
  protected $sourceBackupInfoType = BackupInfo::class;
  protected $sourceBackupInfoDataType = '';

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProgress(OperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setSourceBackupInfo(BackupInfo $sourceBackupInfo)
  {
    $this->sourceBackupInfo = $sourceBackupInfo;
  }
  
  public function getSourceBackupInfo()
  {
    return $this->sourceBackupInfo;
  }
}


class_alias(CopyBackupMetadata::class, 'Google_Service_BigtableAdmin_CopyBackupMetadata');
