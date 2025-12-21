<?php


namespace Google\Service\Backupdr;

class CloudSqlInstanceBackupProperties extends \Google\Model
{
  
  public $databaseInstalledVersion;
  
  public $finalBackup;
  
  public $instanceCreateTime;
  
  public $instanceDeleteTime;
  
  public $instanceTier;
  
  public $sourceInstance;

  
  public function setDatabaseInstalledVersion($databaseInstalledVersion)
  {
    $this->databaseInstalledVersion = $databaseInstalledVersion;
  }
  
  public function getDatabaseInstalledVersion()
  {
    return $this->databaseInstalledVersion;
  }
  
  public function setFinalBackup($finalBackup)
  {
    $this->finalBackup = $finalBackup;
  }
  
  public function getFinalBackup()
  {
    return $this->finalBackup;
  }
  
  public function setInstanceCreateTime($instanceCreateTime)
  {
    $this->instanceCreateTime = $instanceCreateTime;
  }
  
  public function getInstanceCreateTime()
  {
    return $this->instanceCreateTime;
  }
  
  public function setInstanceDeleteTime($instanceDeleteTime)
  {
    $this->instanceDeleteTime = $instanceDeleteTime;
  }
  
  public function getInstanceDeleteTime()
  {
    return $this->instanceDeleteTime;
  }
  
  public function setInstanceTier($instanceTier)
  {
    $this->instanceTier = $instanceTier;
  }
  
  public function getInstanceTier()
  {
    return $this->instanceTier;
  }
  
  public function setSourceInstance($sourceInstance)
  {
    $this->sourceInstance = $sourceInstance;
  }
  
  public function getSourceInstance()
  {
    return $this->sourceInstance;
  }
}


class_alias(CloudSqlInstanceBackupProperties::class, 'Google_Service_Backupdr_CloudSqlInstanceBackupProperties');
