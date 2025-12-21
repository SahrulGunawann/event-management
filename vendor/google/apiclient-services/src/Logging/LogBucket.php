<?php


namespace Google\Service\Logging;

class LogBucket extends \Google\Collection
{
  
  public const LIFECYCLE_STATE_LIFECYCLE_STATE_UNSPECIFIED = 'LIFECYCLE_STATE_UNSPECIFIED';
  
  public const LIFECYCLE_STATE_ACTIVE = 'ACTIVE';
  
  public const LIFECYCLE_STATE_DELETE_REQUESTED = 'DELETE_REQUESTED';
  
  public const LIFECYCLE_STATE_UPDATING = 'UPDATING';
  
  public const LIFECYCLE_STATE_CREATING = 'CREATING';
  
  public const LIFECYCLE_STATE_FAILED = 'FAILED';
  protected $collection_key = 'restrictedFields';
  
  public $analyticsEnabled;
  protected $cmekSettingsType = CmekSettings::class;
  protected $cmekSettingsDataType = '';
  
  public $createTime;
  
  public $description;
  protected $indexConfigsType = IndexConfig::class;
  protected $indexConfigsDataType = 'array';
  
  public $lifecycleState;
  
  public $locked;
  
  public $name;
  
  public $restrictedFields;
  
  public $retentionDays;
  
  public $updateTime;

  
  public function setAnalyticsEnabled($analyticsEnabled)
  {
    $this->analyticsEnabled = $analyticsEnabled;
  }
  
  public function getAnalyticsEnabled()
  {
    return $this->analyticsEnabled;
  }
  
  public function setCmekSettings(CmekSettings $cmekSettings)
  {
    $this->cmekSettings = $cmekSettings;
  }
  
  public function getCmekSettings()
  {
    return $this->cmekSettings;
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
  
  public function setIndexConfigs($indexConfigs)
  {
    $this->indexConfigs = $indexConfigs;
  }
  
  public function getIndexConfigs()
  {
    return $this->indexConfigs;
  }
  
  public function setLifecycleState($lifecycleState)
  {
    $this->lifecycleState = $lifecycleState;
  }
  
  public function getLifecycleState()
  {
    return $this->lifecycleState;
  }
  
  public function setLocked($locked)
  {
    $this->locked = $locked;
  }
  
  public function getLocked()
  {
    return $this->locked;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestrictedFields($restrictedFields)
  {
    $this->restrictedFields = $restrictedFields;
  }
  
  public function getRestrictedFields()
  {
    return $this->restrictedFields;
  }
  
  public function setRetentionDays($retentionDays)
  {
    $this->retentionDays = $retentionDays;
  }
  
  public function getRetentionDays()
  {
    return $this->retentionDays;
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


class_alias(LogBucket::class, 'Google_Service_Logging_LogBucket');
