<?php


namespace Google\Service\Batch;

class TaskExecution extends \Google\Model
{
  
  public $exitCode;

  
  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  
  public function getExitCode()
  {
    return $this->exitCode;
  }
}


class_alias(TaskExecution::class, 'Google_Service_Batch_TaskExecution');
