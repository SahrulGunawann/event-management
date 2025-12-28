<?php


namespace Google\Service\BigtableAdmin;

class BackupInfo extends \Google\Model
{
  
  public $backup;
  
  public $endTime;
  
  public $sourceBackup;
  
  public $sourceTable;
  
  public $startTime;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setSourceBackup($sourceBackup)
  {
    $this->sourceBackup = $sourceBackup;
  }
  
  public function getSourceBackup()
  {
    return $this->sourceBackup;
  }
  
  public function setSourceTable($sourceTable)
  {
    $this->sourceTable = $sourceTable;
  }
  
  public function getSourceTable()
  {
    return $this->sourceTable;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(BackupInfo::class, 'Google_Service_BigtableAdmin_BackupInfo');
