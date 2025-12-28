<?php


namespace Google\Service\Spanner;

class CopyBackupMetadata extends \Google\Model
{
  
  public $cancelTime;
  
  public $name;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';
  
  public $sourceBackup;

  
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
  
  public function setProgress(OperationProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setSourceBackup($sourceBackup)
  {
    $this->sourceBackup = $sourceBackup;
  }
  
  public function getSourceBackup()
  {
    return $this->sourceBackup;
  }
}


class_alias(CopyBackupMetadata::class, 'Google_Service_Spanner_CopyBackupMetadata');
