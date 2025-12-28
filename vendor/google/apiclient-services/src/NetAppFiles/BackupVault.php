<?php


namespace Google\Service\NetAppFiles;

class BackupVault extends \Google\Model
{
  
  public const BACKUP_VAULT_TYPE_BACKUP_VAULT_TYPE_UNSPECIFIED = 'BACKUP_VAULT_TYPE_UNSPECIFIED';
  
  public const BACKUP_VAULT_TYPE_IN_REGION = 'IN_REGION';
  
  public const BACKUP_VAULT_TYPE_CROSS_REGION = 'CROSS_REGION';
  
  public const ENCRYPTION_STATE_ENCRYPTION_STATE_UNSPECIFIED = 'ENCRYPTION_STATE_UNSPECIFIED';
  
  public const ENCRYPTION_STATE_ENCRYPTION_STATE_PENDING = 'ENCRYPTION_STATE_PENDING';
  
  public const ENCRYPTION_STATE_ENCRYPTION_STATE_COMPLETED = 'ENCRYPTION_STATE_COMPLETED';
  
  public const ENCRYPTION_STATE_ENCRYPTION_STATE_IN_PROGRESS = 'ENCRYPTION_STATE_IN_PROGRESS';
  
  public const ENCRYPTION_STATE_ENCRYPTION_STATE_FAILED = 'ENCRYPTION_STATE_FAILED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $backupRegion;
  protected $backupRetentionPolicyType = BackupRetentionPolicy::class;
  protected $backupRetentionPolicyDataType = '';
  
  public $backupVaultType;
  
  public $backupsCryptoKeyVersion;
  
  public $createTime;
  
  public $description;
  
  public $destinationBackupVault;
  
  public $encryptionState;
  
  public $kmsConfig;
  
  public $labels;
  
  public $name;
  
  public $sourceBackupVault;
  
  public $sourceRegion;
  
  public $state;

  
  public function setBackupRegion($backupRegion)
  {
    $this->backupRegion = $backupRegion;
  }
  
  public function getBackupRegion()
  {
    return $this->backupRegion;
  }
  
  public function setBackupRetentionPolicy(BackupRetentionPolicy $backupRetentionPolicy)
  {
    $this->backupRetentionPolicy = $backupRetentionPolicy;
  }
  
  public function getBackupRetentionPolicy()
  {
    return $this->backupRetentionPolicy;
  }
  
  public function setBackupVaultType($backupVaultType)
  {
    $this->backupVaultType = $backupVaultType;
  }
  
  public function getBackupVaultType()
  {
    return $this->backupVaultType;
  }
  
  public function setBackupsCryptoKeyVersion($backupsCryptoKeyVersion)
  {
    $this->backupsCryptoKeyVersion = $backupsCryptoKeyVersion;
  }
  
  public function getBackupsCryptoKeyVersion()
  {
    return $this->backupsCryptoKeyVersion;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDestinationBackupVault($destinationBackupVault)
  {
    $this->destinationBackupVault = $destinationBackupVault;
  }
  
  public function getDestinationBackupVault()
  {
    return $this->destinationBackupVault;
  }
  
  public function setEncryptionState($encryptionState)
  {
    $this->encryptionState = $encryptionState;
  }
  
  public function getEncryptionState()
  {
    return $this->encryptionState;
  }
  
  public function setKmsConfig($kmsConfig)
  {
    $this->kmsConfig = $kmsConfig;
  }
  
  public function getKmsConfig()
  {
    return $this->kmsConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSourceBackupVault($sourceBackupVault)
  {
    $this->sourceBackupVault = $sourceBackupVault;
  }
  
  public function getSourceBackupVault()
  {
    return $this->sourceBackupVault;
  }
  
  public function setSourceRegion($sourceRegion)
  {
    $this->sourceRegion = $sourceRegion;
  }
  
  public function getSourceRegion()
  {
    return $this->sourceRegion;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(BackupVault::class, 'Google_Service_NetAppFiles_BackupVault');
