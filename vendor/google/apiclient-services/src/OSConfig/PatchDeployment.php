<?php


namespace Google\Service\OSConfig;

class PatchDeployment extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  
  public $duration;
  protected $instanceFilterType = PatchInstanceFilter::class;
  protected $instanceFilterDataType = '';
  
  public $lastExecuteTime;
  
  public $name;
  protected $oneTimeScheduleType = OneTimeSchedule::class;
  protected $oneTimeScheduleDataType = '';
  protected $patchConfigType = PatchConfig::class;
  protected $patchConfigDataType = '';
  protected $recurringScheduleType = RecurringSchedule::class;
  protected $recurringScheduleDataType = '';
  protected $rolloutType = PatchRollout::class;
  protected $rolloutDataType = '';
  
  public $state;
  
  public $updateTime;

  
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
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setInstanceFilter(PatchInstanceFilter $instanceFilter)
  {
    $this->instanceFilter = $instanceFilter;
  }
  
  public function getInstanceFilter()
  {
    return $this->instanceFilter;
  }
  
  public function setLastExecuteTime($lastExecuteTime)
  {
    $this->lastExecuteTime = $lastExecuteTime;
  }
  
  public function getLastExecuteTime()
  {
    return $this->lastExecuteTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOneTimeSchedule(OneTimeSchedule $oneTimeSchedule)
  {
    $this->oneTimeSchedule = $oneTimeSchedule;
  }
  
  public function getOneTimeSchedule()
  {
    return $this->oneTimeSchedule;
  }
  
  public function setPatchConfig(PatchConfig $patchConfig)
  {
    $this->patchConfig = $patchConfig;
  }
  
  public function getPatchConfig()
  {
    return $this->patchConfig;
  }
  
  public function setRecurringSchedule(RecurringSchedule $recurringSchedule)
  {
    $this->recurringSchedule = $recurringSchedule;
  }
  
  public function getRecurringSchedule()
  {
    return $this->recurringSchedule;
  }
  
  public function setRollout(PatchRollout $rollout)
  {
    $this->rollout = $rollout;
  }
  
  public function getRollout()
  {
    return $this->rollout;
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


class_alias(PatchDeployment::class, 'Google_Service_OSConfig_PatchDeployment');
