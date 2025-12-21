<?php


namespace Google\Service\WorkloadManager;

class Database extends \Google\Model
{
  
  public $backupFile;
  
  public $backupSchedule;
  
  public $hostVm;
  
  public $name;

  
  public function setBackupFile($backupFile)
  {
    $this->backupFile = $backupFile;
  }
  
  public function getBackupFile()
  {
    return $this->backupFile;
  }
  
  public function setBackupSchedule($backupSchedule)
  {
    $this->backupSchedule = $backupSchedule;
  }
  
  public function getBackupSchedule()
  {
    return $this->backupSchedule;
  }
  
  public function setHostVm($hostVm)
  {
    $this->hostVm = $hostVm;
  }
  
  public function getHostVm()
  {
    return $this->hostVm;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(Database::class, 'Google_Service_WorkloadManager_Database');
