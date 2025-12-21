<?php


namespace Google\Service\CloudBuild;

class TimeoutFields extends \Google\Model
{
  
  public $finally;
  
  public $pipeline;
  
  public $tasks;

  
  public function setFinally($finally)
  {
    $this->finally = $finally;
  }
  
  public function getFinally()
  {
    return $this->finally;
  }
  
  public function setPipeline($pipeline)
  {
    $this->pipeline = $pipeline;
  }
  
  public function getPipeline()
  {
    return $this->pipeline;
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


class_alias(TimeoutFields::class, 'Google_Service_CloudBuild_TimeoutFields');
