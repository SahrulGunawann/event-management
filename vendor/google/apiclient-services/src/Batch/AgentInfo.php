<?php


namespace Google\Service\Batch;

class AgentInfo extends \Google\Collection
{
  
  public const STATE_AGENT_STATE_UNSPECIFIED = 'AGENT_STATE_UNSPECIFIED';
  
  public const STATE_AGENT_STARTING = 'AGENT_STARTING';
  
  public const STATE_AGENT_RUNNING = 'AGENT_RUNNING';
  
  public const STATE_AGENT_STOPPED = 'AGENT_STOPPED';
  protected $collection_key = 'tasks';
  
  public $jobId;
  
  public $reportTime;
  
  public $state;
  
  public $taskGroupId;
  protected $tasksType = AgentTaskInfo::class;
  protected $tasksDataType = 'array';

  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setReportTime($reportTime)
  {
    $this->reportTime = $reportTime;
  }
  
  public function getReportTime()
  {
    return $this->reportTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTaskGroupId($taskGroupId)
  {
    $this->taskGroupId = $taskGroupId;
  }
  
  public function getTaskGroupId()
  {
    return $this->taskGroupId;
  }
  
  public function setTasks($tasks)
  {
    $this->tasks = $tasks;
  }
  
  public function getTasks()
  {
    return $this->tasks;
  }
}


class_alias(AgentInfo::class, 'Google_Service_Batch_AgentInfo');
