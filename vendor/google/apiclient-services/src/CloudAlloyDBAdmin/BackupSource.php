<?php


namespace Google\Service\CloudAlloyDBAdmin;

class BackupSource extends \Google\Model
{
  
  public $backupName;
  
  public $backupUid;

  
  public function setBackupName($backupName)
  {
    $this->backupName = $backupName;
  }
  
  public function getBackupName()
  {
    return $this->backupName;
  }
  
  public function setBackupUid($backupUid)
  {
    $this->backupUid = $backupUid;
  }
  
  public function getBackupUid()
  {
    return $this->backupUid;
  }
}


class_alias(BackupSource::class, 'Google_Service_CloudAlloyDBAdmin_BackupSource');
