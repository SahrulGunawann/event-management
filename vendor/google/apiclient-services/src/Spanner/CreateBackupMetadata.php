<?php


namespace Google\Service\Spanner;

class CreateBackupMetadata extends \Google\Model
{
  
  public $cancelTime;
  
  public $database;
  
  public $name;
  protected $progressType = OperationProgress::class;
  protected $progressDataType = '';

  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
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
}


class_alias(CreateBackupMetadata::class, 'Google_Service_Spanner_CreateBackupMetadata');
