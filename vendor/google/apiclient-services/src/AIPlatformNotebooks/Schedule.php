<?php


namespace Google\Service\AIPlatformNotebooks;

class Schedule extends \Google\Collection
{
  protected $collection_key = 'recentExecutions';
  
  public $createTime;
  
  public $cronSchedule;
  
  public $description;
  
  public $displayName;
  protected $executionTemplateType = ExecutionTemplate::class;
  protected $executionTemplateDataType = '';
  public $executionTemplate;
  
  public $name;
  protected $recentExecutionsType = Execution::class;
  protected $recentExecutionsDataType = 'array';
  public $recentExecutions = [];
  
  public $state;
  
  public $timeZone;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCronSchedule($cronSchedule)
  {
    $this->cronSchedule = $cronSchedule;
  }
  
  public function getCronSchedule()
  {
    return $this->cronSchedule;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExecutionTemplate(ExecutionTemplate $executionTemplate)
  {
    $this->executionTemplate = $executionTemplate;
  }
  
  public function getExecutionTemplate()
  {
    return $this->executionTemplate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRecentExecutions($recentExecutions)
  {
    $this->recentExecutions = $recentExecutions;
  }
  
  public function getRecentExecutions()
  {
    return $this->recentExecutions;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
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


class_alias(Schedule::class, 'Google_Service_AIPlatformNotebooks_Schedule');
