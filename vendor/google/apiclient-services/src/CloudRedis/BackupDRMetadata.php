<?php


namespace Google\Service\CloudRedis;

class BackupDRMetadata extends \Google\Model
{
  protected $backupConfigurationType = BackupConfiguration::class;
  protected $backupConfigurationDataType = '';
  protected $backupRunType = BackupRun::class;
  protected $backupRunDataType = '';
  protected $backupdrConfigurationType = BackupDRConfiguration::class;
  protected $backupdrConfigurationDataType = '';
  
  public $fullResourceName;
  
  public $lastRefreshTime;
  protected $resourceIdType = DatabaseResourceId::class;
  protected $resourceIdDataType = '';

  
  public function setBackupConfiguration(BackupConfiguration $backupConfiguration)
  {
    $this->backupConfiguration = $backupConfiguration;
  }
  
  public function getBackupConfiguration()
  {
    return $this->backupConfiguration;
  }
  
  public function setBackupRun(BackupRun $backupRun)
  {
    $this->backupRun = $backupRun;
  }
  
  public function getBackupRun()
  {
    return $this->backupRun;
  }
  
  public function setBackupdrConfiguration(BackupDRConfiguration $backupdrConfiguration)
  {
    $this->backupdrConfiguration = $backupdrConfiguration;
  }
  
  public function getBackupdrConfiguration()
  {
    return $this->backupdrConfiguration;
  }
  
  public function setFullResourceName($fullResourceName)
  {
    $this->fullResourceName = $fullResourceName;
  }
  
  public function getFullResourceName()
  {
    return $this->fullResourceName;
  }
  
  public function setLastRefreshTime($lastRefreshTime)
  {
    $this->lastRefreshTime = $lastRefreshTime;
  }
  
  public function getLastRefreshTime()
  {
    return $this->lastRefreshTime;
  }
  
  public function setResourceId(DatabaseResourceId $resourceId)
  {
    $this->resourceId = $resourceId;
  }
  
  public function getResourceId()
  {
    return $this->resourceId;
  }
}


class_alias(BackupDRMetadata::class, 'Google_Service_CloudRedis_BackupDRMetadata');
