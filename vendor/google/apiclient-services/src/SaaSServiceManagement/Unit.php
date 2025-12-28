<?php


namespace Google\Service\SaaSServiceManagement;

class Unit extends \Google\Collection
{
  public const MANAGEMENT_MODE_MANAGEMENT_MODE_UNSPECIFIED = 'MANAGEMENT_MODE_UNSPECIFIED';
  
  public const MANAGEMENT_MODE_MANAGEMENT_MODE_USER = 'MANAGEMENT_MODE_USER';
  
  public const MANAGEMENT_MODE_MANAGEMENT_MODE_SYSTEM = 'MANAGEMENT_MODE_SYSTEM';
  
  public const STATE_UNIT_STATE_UNSPECIFIED = 'UNIT_STATE_UNSPECIFIED';
  
  public const STATE_UNIT_STATE_NOT_PROVISIONED = 'UNIT_STATE_NOT_PROVISIONED';
  
  public const STATE_UNIT_STATE_PROVISIONING = 'UNIT_STATE_PROVISIONING';
  
  public const STATE_UNIT_STATE_UPDATING = 'UNIT_STATE_UPDATING';
  
  public const STATE_UNIT_STATE_DEPROVISIONING = 'UNIT_STATE_DEPROVISIONING';
  
  public const STATE_UNIT_STATE_READY = 'UNIT_STATE_READY';
  
  public const STATE_UNIT_STATE_ERROR = 'UNIT_STATE_ERROR';
  public const SYSTEM_MANAGED_STATE_SYSTEM_MANAGED_STATE_UNSPECIFIED = 'SYSTEM_MANAGED_STATE_UNSPECIFIED';
  
  public const SYSTEM_MANAGED_STATE_SYSTEM_MANAGED_STATE_ACTIVE = 'SYSTEM_MANAGED_STATE_ACTIVE';
  
  public const SYSTEM_MANAGED_STATE_SYSTEM_MANAGED_STATE_INACTIVE = 'SYSTEM_MANAGED_STATE_INACTIVE';
  
  public const SYSTEM_MANAGED_STATE_SYSTEM_MANAGED_STATE_DECOMMISSIONED = 'SYSTEM_MANAGED_STATE_DECOMMISSIONED';
  protected $collection_key = 'scheduledOperations';
  
  public $annotations;
  protected $conditionsType = UnitCondition::class;
  protected $conditionsDataType = 'array';
  
  public $createTime;
  protected $dependenciesType = UnitDependency::class;
  protected $dependenciesDataType = 'array';
  protected $dependentsType = UnitDependency::class;
  protected $dependentsDataType = 'array';
  
  public $etag;
  protected $inputVariablesType = UnitVariable::class;
  protected $inputVariablesDataType = 'array';
  
  public $labels;
  protected $maintenanceType = MaintenanceSettings::class;
  protected $maintenanceDataType = '';
  
  public $managementMode;
  
  public $name;
  
  public $ongoingOperations;
  protected $outputVariablesType = UnitVariable::class;
  protected $outputVariablesDataType = 'array';
  
  public $pendingOperations;
  
  public $release;
  
  public $scheduledOperations;
  
  public $state;
  
  public $systemCleanupAt;
  
  public $systemManagedState;
  
  public $tenant;
  
  public $uid;
  
  public $unitKind;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDependencies($dependencies)
  {
    $this->dependencies = $dependencies;
  }
  
  public function getDependencies()
  {
    return $this->dependencies;
  }
  
  public function setDependents($dependents)
  {
    $this->dependents = $dependents;
  }
  
  public function getDependents()
  {
    return $this->dependents;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setInputVariables($inputVariables)
  {
    $this->inputVariables = $inputVariables;
  }
  
  public function getInputVariables()
  {
    return $this->inputVariables;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaintenance(MaintenanceSettings $maintenance)
  {
    $this->maintenance = $maintenance;
  }
  
  public function getMaintenance()
  {
    return $this->maintenance;
  }
  
  public function setManagementMode($managementMode)
  {
    $this->managementMode = $managementMode;
  }
  
  public function getManagementMode()
  {
    return $this->managementMode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOngoingOperations($ongoingOperations)
  {
    $this->ongoingOperations = $ongoingOperations;
  }
  
  public function getOngoingOperations()
  {
    return $this->ongoingOperations;
  }
  
  public function setOutputVariables($outputVariables)
  {
    $this->outputVariables = $outputVariables;
  }
  
  public function getOutputVariables()
  {
    return $this->outputVariables;
  }
  
  public function setPendingOperations($pendingOperations)
  {
    $this->pendingOperations = $pendingOperations;
  }
  
  public function getPendingOperations()
  {
    return $this->pendingOperations;
  }
  
  public function setRelease($release)
  {
    $this->release = $release;
  }
  
  public function getRelease()
  {
    return $this->release;
  }
  
  public function setScheduledOperations($scheduledOperations)
  {
    $this->scheduledOperations = $scheduledOperations;
  }
  
  public function getScheduledOperations()
  {
    return $this->scheduledOperations;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSystemCleanupAt($systemCleanupAt)
  {
    $this->systemCleanupAt = $systemCleanupAt;
  }
  
  public function getSystemCleanupAt()
  {
    return $this->systemCleanupAt;
  }
  
  public function setSystemManagedState($systemManagedState)
  {
    $this->systemManagedState = $systemManagedState;
  }
  
  public function getSystemManagedState()
  {
    return $this->systemManagedState;
  }
  
  public function setTenant($tenant)
  {
    $this->tenant = $tenant;
  }
  
  public function getTenant()
  {
    return $this->tenant;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUnitKind($unitKind)
  {
    $this->unitKind = $unitKind;
  }
  
  public function getUnitKind()
  {
    return $this->unitKind;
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


class_alias(Unit::class, 'Google_Service_SaaSServiceManagement_Unit');
