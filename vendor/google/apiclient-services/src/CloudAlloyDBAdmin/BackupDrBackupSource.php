<?php


namespace Google\Service\CloudAlloyDBAdmin;

class BackupDrBackupSource extends \Google\Model
{
  
  public $backup;

  
  public function setBackup($backup)
  {
    $this->backup = $backup;
  }
  
  public function getBackup()
  {
    return $this->backup;
  }
}


class_alias(BackupDrBackupSource::class, 'Google_Service_CloudAlloyDBAdmin_BackupDrBackupSource');
