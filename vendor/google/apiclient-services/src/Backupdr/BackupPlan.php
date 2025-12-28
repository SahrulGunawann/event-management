<?php


namespace Google\Service\Backupdr;

class BackupPlan extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  protected $collection_key = 'supportedResourceTypes';
  protected $backupRulesType = BackupRule::class;
  protected $backupRulesDataType = 'array';
  
  public $backupVault;
  
  public $backupVaultServiceAccount;
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $logRetentionDays;
  
  public $maxCustomOnDemandRetentionDays;
  
  public $name;
  
  public $resourceType;
  
  public $revisionId;
  
  public $revisionName;
  
  public $state;
  
  public $supportedResourceTypes;
  
  public $updateTime;

  
  public function setBackupRules($backupRules)
  {
    $this->backupRules = $backupRules;
  }
  
  public function getBackupRules()
  {
    return $this->backupRules;
  }
  
  public function setBackupVault($backupVault)
  {
    $this->backupVault = $backupVault;
  }
  
  public function getBackupVault()
  {
    return $this->backupVault;
  }
  
  public function setBackupVaultServiceAccount($backupVaultServiceAccount)
  {
    $this->backupVaultServiceAccount = $backupVaultServiceAccount;
  }
  
  public function getBackupVaultServiceAccount()
  {
    return $this->backupVaultServiceAccount;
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
  
  public function setLogRetentionDays($logRetentionDays)
  {
    $this->logRetentionDays = $logRetentionDays;
  }
  
  public function getLogRetentionDays()
  {
    return $this->logRetentionDays;
  }
  
  public function setMaxCustomOnDemandRetentionDays($maxCustomOnDemandRetentionDays)
  {
    $this->maxCustomOnDemandRetentionDays = $maxCustomOnDemandRetentionDays;
  }
  
  public function getMaxCustomOnDemandRetentionDays()
  {
    return $this->maxCustomOnDemandRetentionDays;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setRevisionName($revisionName)
  {
    $this->revisionName = $revisionName;
  }
  
  public function getRevisionName()
  {
    return $this->revisionName;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSupportedResourceTypes($supportedResourceTypes)
  {
    $this->supportedResourceTypes = $supportedResourceTypes;
  }
  
  public function getSupportedResourceTypes()
  {
    return $this->supportedResourceTypes;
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


class_alias(BackupPlan::class, 'Google_Service_Backupdr_BackupPlan');
