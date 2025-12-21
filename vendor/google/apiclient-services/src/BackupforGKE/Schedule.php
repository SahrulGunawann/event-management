<?php


namespace Google\Service\BackupforGKE;

class Schedule extends \Google\Model
{
  
  public $cronSchedule;
  
  public $nextScheduledBackupTime;
  
  public $paused;
  protected $rpoConfigType = RpoConfig::class;
  protected $rpoConfigDataType = '';

  
  public function setCronSchedule($cronSchedule)
  {
    $this->cronSchedule = $cronSchedule;
  }
  
  public function getCronSchedule()
  {
    return $this->cronSchedule;
  }
  
  public function setNextScheduledBackupTime($nextScheduledBackupTime)
  {
    $this->nextScheduledBackupTime = $nextScheduledBackupTime;
  }
  
  public function getNextScheduledBackupTime()
  {
    return $this->nextScheduledBackupTime;
  }
  
  public function setPaused($paused)
  {
    $this->paused = $paused;
  }
  
  public function getPaused()
  {
    return $this->paused;
  }
  
  public function setRpoConfig(RpoConfig $rpoConfig)
  {
    $this->rpoConfig = $rpoConfig;
  }
  
  public function getRpoConfig()
  {
    return $this->rpoConfig;
  }
}


class_alias(Schedule::class, 'Google_Service_BackupforGKE_Schedule');
