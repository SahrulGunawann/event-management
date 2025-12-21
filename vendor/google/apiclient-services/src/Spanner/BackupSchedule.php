<?php


namespace Google\Service\Spanner;

class BackupSchedule extends \Google\Model
{
  protected $encryptionConfigType = CreateBackupEncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  protected $fullBackupSpecType = FullBackupSpec::class;
  protected $fullBackupSpecDataType = '';
  protected $incrementalBackupSpecType = IncrementalBackupSpec::class;
  protected $incrementalBackupSpecDataType = '';
  
  public $name;
  
  public $retentionDuration;
  protected $specType = BackupScheduleSpec::class;
  protected $specDataType = '';
  
  public $updateTime;

  
  public function setEncryptionConfig(CreateBackupEncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setFullBackupSpec(FullBackupSpec $fullBackupSpec)
  {
    $this->fullBackupSpec = $fullBackupSpec;
  }
  
  public function getFullBackupSpec()
  {
    return $this->fullBackupSpec;
  }
  
  public function setIncrementalBackupSpec(IncrementalBackupSpec $incrementalBackupSpec)
  {
    $this->incrementalBackupSpec = $incrementalBackupSpec;
  }
  
  public function getIncrementalBackupSpec()
  {
    return $this->incrementalBackupSpec;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRetentionDuration($retentionDuration)
  {
    $this->retentionDuration = $retentionDuration;
  }
  
  public function getRetentionDuration()
  {
    return $this->retentionDuration;
  }
  
  public function setSpec(BackupScheduleSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(BackupSchedule::class, 'Google_Service_Spanner_BackupSchedule');
