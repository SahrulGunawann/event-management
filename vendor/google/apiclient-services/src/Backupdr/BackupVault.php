<?php


namespace Google\Service\Backupdr;

class BackupVault extends \Google\Model
{
  
  public const ACCESS_RESTRICTION_ACCESS_RESTRICTION_UNSPECIFIED = 'ACCESS_RESTRICTION_UNSPECIFIED';
  
  public const ACCESS_RESTRICTION_WITHIN_PROJECT = 'WITHIN_PROJECT';
  
  public const ACCESS_RESTRICTION_WITHIN_ORGANIZATION = 'WITHIN_ORGANIZATION';
  
  public const ACCESS_RESTRICTION_UNRESTRICTED = 'UNRESTRICTED';
  
  public const ACCESS_RESTRICTION_WITHIN_ORG_BUT_UNRESTRICTED_FOR_BA = 'WITHIN_ORG_BUT_UNRESTRICTED_FOR_BA';
  
  public const BACKUP_RETENTION_INHERITANCE_BACKUP_RETENTION_INHERITANCE_UNSPECIFIED = 'BACKUP_RETENTION_INHERITANCE_UNSPECIFIED';
  
  public const BACKUP_RETENTION_INHERITANCE_INHERIT_VAULT_RETENTION = 'INHERIT_VAULT_RETENTION';
  
  public const BACKUP_RETENTION_INHERITANCE_MATCH_BACKUP_EXPIRE_TIME = 'MATCH_BACKUP_EXPIRE_TIME';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public $accessRestriction;
  
  public $annotations;
  
  public $backupCount;
  
  public $backupMinimumEnforcedRetentionDuration;
  
  public $backupRetentionInheritance;
  
  public $createTime;
  
  public $deletable;
  
  public $description;
  
  public $effectiveTime;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $serviceAccount;
  
  public $state;
  
  public $totalStoredBytes;
  
  public $uid;
  
  public $updateTime;

  
  public function setAccessRestriction($accessRestriction)
  {
    $this->accessRestriction = $accessRestriction;
  }
  
  public function getAccessRestriction()
  {
    return $this->accessRestriction;
  }
  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBackupCount($backupCount)
  {
    $this->backupCount = $backupCount;
  }
  
  public function getBackupCount()
  {
    return $this->backupCount;
  }
  
  public function setBackupMinimumEnforcedRetentionDuration($backupMinimumEnforcedRetentionDuration)
  {
    $this->backupMinimumEnforcedRetentionDuration = $backupMinimumEnforcedRetentionDuration;
  }
  
  public function getBackupMinimumEnforcedRetentionDuration()
  {
    return $this->backupMinimumEnforcedRetentionDuration;
  }
  
  public function setBackupRetentionInheritance($backupRetentionInheritance)
  {
    $this->backupRetentionInheritance = $backupRetentionInheritance;
  }
  
  public function getBackupRetentionInheritance()
  {
    return $this->backupRetentionInheritance;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeletable($deletable)
  {
    $this->deletable = $deletable;
  }
  
  public function getDeletable()
  {
    return $this->deletable;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEffectiveTime($effectiveTime)
  {
    $this->effectiveTime = $effectiveTime;
  }
  
  public function getEffectiveTime()
  {
    return $this->effectiveTime;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTotalStoredBytes($totalStoredBytes)
  {
    $this->totalStoredBytes = $totalStoredBytes;
  }
  
  public function getTotalStoredBytes()
  {
    return $this->totalStoredBytes;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(BackupVault::class, 'Google_Service_Backupdr_BackupVault');
