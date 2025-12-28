<?php


namespace Google\Service\Spanner;

class CopyBackupRequest extends \Google\Model
{
  
  public $backupId;
  protected $encryptionConfigType = CopyBackupEncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $expireTime;
  
  public $sourceBackup;

  
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  
  public function getBackupId()
  {
    return $this->backupId;
  }
  
  public function setEncryptionConfig(CopyBackupEncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setSourceBackup($sourceBackup)
  {
    $this->sourceBackup = $sourceBackup;
  }
  
  public function getSourceBackup()
  {
    return $this->sourceBackup;
  }
}


class_alias(CopyBackupRequest::class, 'Google_Service_Spanner_CopyBackupRequest');
