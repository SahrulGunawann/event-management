<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabaseBackupProperties extends \Google\Model
{
  
  public const LIFECYCLE_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const LIFECYCLE_STATE_CREATING = 'CREATING';
  
  public const LIFECYCLE_STATE_ACTIVE = 'ACTIVE';
  
  public const LIFECYCLE_STATE_DELETING = 'DELETING';
  
  public const LIFECYCLE_STATE_DELETED = 'DELETED';
  
  public const LIFECYCLE_STATE_FAILED = 'FAILED';
  
  public const LIFECYCLE_STATE_UPDATING = 'UPDATING';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_INCREMENTAL = 'INCREMENTAL';
  
  public const TYPE_FULL = 'FULL';
  
  public const TYPE_LONG_TERM = 'LONG_TERM';
  
  public $availableTillTime;
  
  public $compartmentId;
  
  public $databaseSizeTb;
  
  public $dbVersion;
  
  public $endTime;
  
  public $isAutomaticBackup;
  
  public $isLongTermBackup;
  
  public $isRestorable;
  
  public $keyStoreId;
  
  public $keyStoreWallet;
  
  public $kmsKeyId;
  
  public $kmsKeyVersionId;
  
  public $lifecycleDetails;
  
  public $lifecycleState;
  
  public $ocid;
  
  public $retentionPeriodDays;
  
  public $sizeTb;
  
  public $startTime;
  
  public $type;
  
  public $vaultId;

  
  public function setAvailableTillTime($availableTillTime)
  {
    $this->availableTillTime = $availableTillTime;
  }
  
  public function getAvailableTillTime()
  {
    return $this->availableTillTime;
  }
  
  public function setCompartmentId($compartmentId)
  {
    $this->compartmentId = $compartmentId;
  }
  
  public function getCompartmentId()
  {
    return $this->compartmentId;
  }
  
  public function setDatabaseSizeTb($databaseSizeTb)
  {
    $this->databaseSizeTb = $databaseSizeTb;
  }
  
  public function getDatabaseSizeTb()
  {
    return $this->databaseSizeTb;
  }
  
  public function setDbVersion($dbVersion)
  {
    $this->dbVersion = $dbVersion;
  }
  
  public function getDbVersion()
  {
    return $this->dbVersion;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setIsAutomaticBackup($isAutomaticBackup)
  {
    $this->isAutomaticBackup = $isAutomaticBackup;
  }
  
  public function getIsAutomaticBackup()
  {
    return $this->isAutomaticBackup;
  }
  
  public function setIsLongTermBackup($isLongTermBackup)
  {
    $this->isLongTermBackup = $isLongTermBackup;
  }
  
  public function getIsLongTermBackup()
  {
    return $this->isLongTermBackup;
  }
  
  public function setIsRestorable($isRestorable)
  {
    $this->isRestorable = $isRestorable;
  }
  
  public function getIsRestorable()
  {
    return $this->isRestorable;
  }
  
  public function setKeyStoreId($keyStoreId)
  {
    $this->keyStoreId = $keyStoreId;
  }
  
  public function getKeyStoreId()
  {
    return $this->keyStoreId;
  }
  
  public function setKeyStoreWallet($keyStoreWallet)
  {
    $this->keyStoreWallet = $keyStoreWallet;
  }
  
  public function getKeyStoreWallet()
  {
    return $this->keyStoreWallet;
  }
  
  public function setKmsKeyId($kmsKeyId)
  {
    $this->kmsKeyId = $kmsKeyId;
  }
  
  public function getKmsKeyId()
  {
    return $this->kmsKeyId;
  }
  
  public function setKmsKeyVersionId($kmsKeyVersionId)
  {
    $this->kmsKeyVersionId = $kmsKeyVersionId;
  }
  
  public function getKmsKeyVersionId()
  {
    return $this->kmsKeyVersionId;
  }
  
  public function setLifecycleDetails($lifecycleDetails)
  {
    $this->lifecycleDetails = $lifecycleDetails;
  }
  
  public function getLifecycleDetails()
  {
    return $this->lifecycleDetails;
  }
  
  public function setLifecycleState($lifecycleState)
  {
    $this->lifecycleState = $lifecycleState;
  }
  
  public function getLifecycleState()
  {
    return $this->lifecycleState;
  }
  
  public function setOcid($ocid)
  {
    $this->ocid = $ocid;
  }
  
  public function getOcid()
  {
    return $this->ocid;
  }
  
  public function setRetentionPeriodDays($retentionPeriodDays)
  {
    $this->retentionPeriodDays = $retentionPeriodDays;
  }
  
  public function getRetentionPeriodDays()
  {
    return $this->retentionPeriodDays;
  }
  
  public function setSizeTb($sizeTb)
  {
    $this->sizeTb = $sizeTb;
  }
  
  public function getSizeTb()
  {
    return $this->sizeTb;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setVaultId($vaultId)
  {
    $this->vaultId = $vaultId;
  }
  
  public function getVaultId()
  {
    return $this->vaultId;
  }
}


class_alias(AutonomousDatabaseBackupProperties::class, 'Google_Service_OracleDatabase_AutonomousDatabaseBackupProperties');
