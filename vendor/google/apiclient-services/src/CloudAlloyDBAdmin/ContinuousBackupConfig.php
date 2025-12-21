<?php


namespace Google\Service\CloudAlloyDBAdmin;

class ContinuousBackupConfig extends \Google\Model
{
  
  public $enabled;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $recoveryWindowDays;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setRecoveryWindowDays($recoveryWindowDays)
  {
    $this->recoveryWindowDays = $recoveryWindowDays;
  }
  
  public function getRecoveryWindowDays()
  {
    return $this->recoveryWindowDays;
  }
}


class_alias(ContinuousBackupConfig::class, 'Google_Service_CloudAlloyDBAdmin_ContinuousBackupConfig');
