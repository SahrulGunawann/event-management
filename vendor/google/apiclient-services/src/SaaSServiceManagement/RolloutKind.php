<?php


namespace Google\Service\SaaSServiceManagement;

class RolloutKind extends \Google\Model
{
  public const MAINTENANCE_POLICY_ENFORCEMENT_MAINTENANCE_POLICY_ENFORCEMENT_UNSPECIFIED = 'MAINTENANCE_POLICY_ENFORCEMENT_UNSPECIFIED';
  public const MAINTENANCE_POLICY_ENFORCEMENT_MAINTENANCE_POLICY_ENFORCEMENT_STRICT = 'MAINTENANCE_POLICY_ENFORCEMENT_STRICT';
  public const MAINTENANCE_POLICY_ENFORCEMENT_MAINTENANCE_POLICY_ENFORCEMENT_IGNORED = 'MAINTENANCE_POLICY_ENFORCEMENT_IGNORED';
  public const MAINTENANCE_POLICY_ENFORCEMENT_MAINTENANCE_POLICY_ENFORCEMENT_SKIPPED = 'MAINTENANCE_POLICY_ENFORCEMENT_SKIPPED';
  
  public const UPDATE_UNIT_KIND_STRATEGY_UPDATE_UNIT_KIND_STRATEGY_UNSPECIFIED = 'UPDATE_UNIT_KIND_STRATEGY_UNSPECIFIED';
  
  public const UPDATE_UNIT_KIND_STRATEGY_UPDATE_UNIT_KIND_STRATEGY_ON_START = 'UPDATE_UNIT_KIND_STRATEGY_ON_START';
  
  public const UPDATE_UNIT_KIND_STRATEGY_UPDATE_UNIT_KIND_STRATEGY_NEVER = 'UPDATE_UNIT_KIND_STRATEGY_NEVER';
  
  public $annotations;
  
  public $createTime;
  protected $errorBudgetType = ErrorBudget::class;
  protected $errorBudgetDataType = '';
  
  public $etag;
  
  public $labels;
  
  public $maintenancePolicyEnforcement;
  
  public $name;
  
  public $rolloutOrchestrationStrategy;
  
  public $uid;
  
  public $unitFilter;
  
  public $unitKind;
  
  public $updateTime;
  
  public $updateUnitKindStrategy;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setErrorBudget(ErrorBudget $errorBudget)
  {
    $this->errorBudget = $errorBudget;
  }
  
  public function getErrorBudget()
  {
    return $this->errorBudget;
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
  
  public function setMaintenancePolicyEnforcement($maintenancePolicyEnforcement)
  {
    $this->maintenancePolicyEnforcement = $maintenancePolicyEnforcement;
  }
  
  public function getMaintenancePolicyEnforcement()
  {
    return $this->maintenancePolicyEnforcement;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRolloutOrchestrationStrategy($rolloutOrchestrationStrategy)
  {
    $this->rolloutOrchestrationStrategy = $rolloutOrchestrationStrategy;
  }
  
  public function getRolloutOrchestrationStrategy()
  {
    return $this->rolloutOrchestrationStrategy;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUnitFilter($unitFilter)
  {
    $this->unitFilter = $unitFilter;
  }
  
  public function getUnitFilter()
  {
    return $this->unitFilter;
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
  
  public function setUpdateUnitKindStrategy($updateUnitKindStrategy)
  {
    $this->updateUnitKindStrategy = $updateUnitKindStrategy;
  }
  
  public function getUpdateUnitKindStrategy()
  {
    return $this->updateUnitKindStrategy;
  }
}


class_alias(RolloutKind::class, 'Google_Service_SaaSServiceManagement_RolloutKind');
