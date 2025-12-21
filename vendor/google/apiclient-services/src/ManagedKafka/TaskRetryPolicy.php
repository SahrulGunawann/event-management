<?php


namespace Google\Service\ManagedKafka;

class TaskRetryPolicy extends \Google\Model
{
  
  public $maximumBackoff;
  
  public $minimumBackoff;
  
  public $taskRetryDisabled;

  
  public function setMaximumBackoff($maximumBackoff)
  {
    $this->maximumBackoff = $maximumBackoff;
  }
  
  public function getMaximumBackoff()
  {
    return $this->maximumBackoff;
  }
  
  public function setMinimumBackoff($minimumBackoff)
  {
    $this->minimumBackoff = $minimumBackoff;
  }
  
  public function getMinimumBackoff()
  {
    return $this->minimumBackoff;
  }
  
  public function setTaskRetryDisabled($taskRetryDisabled)
  {
    $this->taskRetryDisabled = $taskRetryDisabled;
  }
  
  public function getTaskRetryDisabled()
  {
    return $this->taskRetryDisabled;
  }
}


class_alias(TaskRetryPolicy::class, 'Google_Service_ManagedKafka_TaskRetryPolicy');
