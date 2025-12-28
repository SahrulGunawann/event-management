<?php


namespace Google\Service\CloudRedis;

class ManagedBackupSource extends \Google\Model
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


class_alias(ManagedBackupSource::class, 'Google_Service_CloudRedis_ManagedBackupSource');
