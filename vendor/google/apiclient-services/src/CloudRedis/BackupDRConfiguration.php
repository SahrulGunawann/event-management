<?php


namespace Google\Service\CloudRedis;

class BackupDRConfiguration extends \Google\Model
{
  
  public $backupdrManaged;

  
  public function setBackupdrManaged($backupdrManaged)
  {
    $this->backupdrManaged = $backupdrManaged;
  }
  
  public function getBackupdrManaged()
  {
    return $this->backupdrManaged;
  }
}


class_alias(BackupDRConfiguration::class, 'Google_Service_CloudRedis_BackupDRConfiguration');
