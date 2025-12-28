<?php


namespace Google\Service\Backupdr;

class BackupPlanAssociation extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  protected $collection_key = 'rulesConfigInfo';
  
  public $backupPlan;
  
  public $backupPlanRevisionId;
  
  public $backupPlanRevisionName;
  protected $cloudSqlInstanceBackupPlanAssociationPropertiesType = CloudSqlInstanceBackupPlanAssociationProperties::class;
  protected $cloudSqlInstanceBackupPlanAssociationPropertiesDataType = '';
  
  public $createTime;
  
  public $dataSource;
  
  public $name;
  
  public $resource;
  
  public $resourceType;
  protected $rulesConfigInfoType = RuleConfigInfo::class;
  protected $rulesConfigInfoDataType = 'array';
  
  public $state;
  
  public $updateTime;

  
  public function setBackupPlan($backupPlan)
  {
    $this->backupPlan = $backupPlan;
  }
  
  public function getBackupPlan()
  {
    return $this->backupPlan;
  }
  
  public function setBackupPlanRevisionId($backupPlanRevisionId)
  {
    $this->backupPlanRevisionId = $backupPlanRevisionId;
  }
  
  public function getBackupPlanRevisionId()
  {
    return $this->backupPlanRevisionId;
  }
  
  public function setBackupPlanRevisionName($backupPlanRevisionName)
  {
    $this->backupPlanRevisionName = $backupPlanRevisionName;
  }
  
  public function getBackupPlanRevisionName()
  {
    return $this->backupPlanRevisionName;
  }
  
  public function setCloudSqlInstanceBackupPlanAssociationProperties(CloudSqlInstanceBackupPlanAssociationProperties $cloudSqlInstanceBackupPlanAssociationProperties)
  {
    $this->cloudSqlInstanceBackupPlanAssociationProperties = $cloudSqlInstanceBackupPlanAssociationProperties;
  }
  
  public function getCloudSqlInstanceBackupPlanAssociationProperties()
  {
    return $this->cloudSqlInstanceBackupPlanAssociationProperties;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataSource($dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setResourceType($resourceType)
  {
    $this->resourceType = $resourceType;
  }
  
  public function getResourceType()
  {
    return $this->resourceType;
  }
  
  public function setRulesConfigInfo($rulesConfigInfo)
  {
    $this->rulesConfigInfo = $rulesConfigInfo;
  }
  
  public function getRulesConfigInfo()
  {
    return $this->rulesConfigInfo;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(BackupPlanAssociation::class, 'Google_Service_Backupdr_BackupPlanAssociation');
