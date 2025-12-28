<?php


namespace Google\Service\Batch;

class ReportAgentStateResponse extends \Google\Collection
{
  protected $collection_key = 'tasks';
  
  public $defaultReportInterval;
  
  public $minReportInterval;
  protected $tasksType = AgentTask::class;
  protected $tasksDataType = 'array';
  
  public $useBatchMonitoredResource;

  
  public function setDefaultReportInterval($defaultReportInterval)
  {
    $this->defaultReportInterval = $defaultReportInterval;
  }
  
  public function getDefaultReportInterval()
  {
    return $this->defaultReportInterval;
  }
  
  public function setMinReportInterval($minReportInterval)
  {
    $this->minReportInterval = $minReportInterval;
  }
  
  public function getMinReportInterval()
  {
    return $this->minReportInterval;
  }
  
  public function setTasks($tasks)
  {
    $this->tasks = $tasks;
  }
  
  public function getTasks()
  {
    return $this->tasks;
  }
  
  public function setUseBatchMonitoredResource($useBatchMonitoredResource)
  {
    $this->useBatchMonitoredResource = $useBatchMonitoredResource;
  }
  
  public function getUseBatchMonitoredResource()
  {
    return $this->useBatchMonitoredResource;
  }
}


class_alias(ReportAgentStateResponse::class, 'Google_Service_Batch_ReportAgentStateResponse');
