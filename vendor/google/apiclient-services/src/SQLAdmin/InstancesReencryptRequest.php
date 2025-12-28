<?php


namespace Google\Service\SQLAdmin;

class InstancesReencryptRequest extends \Google\Model
{
  protected $backupReencryptionConfigType = BackupReencryptionConfig::class;
  protected $backupReencryptionConfigDataType = '';

  
  public function setBackupReencryptionConfig(BackupReencryptionConfig $backupReencryptionConfig)
  {
    $this->backupReencryptionConfig = $backupReencryptionConfig;
  }
  
  public function getBackupReencryptionConfig()
  {
    return $this->backupReencryptionConfig;
  }
}


class_alias(InstancesReencryptRequest::class, 'Google_Service_SQLAdmin_InstancesReencryptRequest');
