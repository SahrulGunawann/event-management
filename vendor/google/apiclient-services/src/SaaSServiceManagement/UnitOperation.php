<?php


namespace Google\Service\SaaSServiceManagement;

class UnitOperation extends \Google\Collection
{
  
  public const ERROR_CATEGORY_UNIT_OPERATION_ERROR_CATEGORY_UNSPECIFIED = 'UNIT_OPERATION_ERROR_CATEGORY_UNSPECIFIED';
  
  public const ERROR_CATEGORY_NOT_APPLICABLE = 'NOT_APPLICABLE';
  
  public const ERROR_CATEGORY_FATAL = 'FATAL';
  
  public const ERROR_CATEGORY_RETRIABLE = 'RETRIABLE';
  
  public const ERROR_CATEGORY_IGNORABLE = 'IGNORABLE';
  
  public const ERROR_CATEGORY_STANDARD = 'STANDARD';
  public const STATE_UNIT_OPERATION_STATE_UNKNOWN = 'UNIT_OPERATION_STATE_UNKNOWN';
  
  public const STATE_UNIT_OPERATION_STATE_PENDING = 'UNIT_OPERATION_STATE_PENDING';
  
  public const STATE_UNIT_OPERATION_STATE_SCHEDULED = 'UNIT_OPERATION_STATE_SCHEDULED';
  
  public const STATE_UNIT_OPERATION_STATE_RUNNING = 'UNIT_OPERATION_STATE_RUNNING';
  
  public const STATE_UNIT_OPERATION_STATE_SUCCEEDED = 'UNIT_OPERATION_STATE_SUCCEEDED';
  
  public const STATE_UNIT_OPERATION_STATE_FAILED = 'UNIT_OPERATION_STATE_FAILED';
  
  public const STATE_UNIT_OPERATION_STATE_CANCELLED = 'UNIT_OPERATION_STATE_CANCELLED';
  protected $collection_key = 'conditions';
  
  public $annotations;
  
  public $cancel;
  protected $conditionsType = UnitOperationCondition::class;
  protected $conditionsDataType = 'array';
  
  public $createTime;
  protected $deprovisionType = Deprovision::class;
  protected $deprovisionDataType = '';
  
  public $engineState;
  
  public $errorCategory;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $parentUnitOperation;
  protected $provisionType = Provision::class;
  protected $provisionDataType = '';
  
  public $rollout;
  protected $scheduleType = Schedule::class;
  protected $scheduleDataType = '';
  
  public $state;
  
  public $uid;
  
  public $unit;
  
  public $updateTime;
  protected $upgradeType = Upgrade::class;
  protected $upgradeDataType = '';

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCancel($cancel)
  {
    $this->cancel = $cancel;
  }
  
  public function getCancel()
  {
    return $this->cancel;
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
  
  public function setDeprovision(Deprovision $deprovision)
  {
    $this->deprovision = $deprovision;
  }
  
  public function getDeprovision()
  {
    return $this->deprovision;
  }
  
  public function setEngineState($engineState)
  {
    $this->engineState = $engineState;
  }
  
  public function getEngineState()
  {
    return $this->engineState;
  }
  
  public function setErrorCategory($errorCategory)
  {
    $this->errorCategory = $errorCategory;
  }
  
  public function getErrorCategory()
  {
    return $this->errorCategory;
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
  
  public function setParentUnitOperation($parentUnitOperation)
  {
    $this->parentUnitOperation = $parentUnitOperation;
  }
  
  public function getParentUnitOperation()
  {
    return $this->parentUnitOperation;
  }
  
  public function setProvision(Provision $provision)
  {
    $this->provision = $provision;
  }
  
  public function getProvision()
  {
    return $this->provision;
  }
  
  public function setRollout($rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
  }
  
  public function setSchedule(Schedule $schedule)
  {
    $this->schedule = $schedule;
  }
  
  public function getSchedule()
  {
    return $this->schedule;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUpgrade(Upgrade $upgrade)
  {
    $this->upgrade = $upgrade;
  }
  
  public function getUpgrade()
  {
    return $this->upgrade;
  }
}


class_alias(UnitOperation::class, 'Google_Service_SaaSServiceManagement_UnitOperation');
