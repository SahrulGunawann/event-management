<?php


namespace Google\Service\DataprocMetastore;

class Restore extends \Google\Model
{
  
  public $backup;
  
  public $backupLocation;
  
  public $details;
  
  public $endTime;
  
  public $startTime;
  
  public $state;
  
  public $type;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setBackupLocation($backupLocation)
  {
    $this->backupLocation = $backupLocation;
  }
  
  public function getBackupLocation()
  {
    return $this->backupLocation;
  }
  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Restore::class, 'Google_Service_DataprocMetastore_Restore');
