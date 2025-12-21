<?php


namespace Google\Service\Dataflow;

class ShellTask extends \Google\Model
{
  
  public $command;
  
  public $exitCode;

  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  
  public function getExitCode()
  {
    return $this->exitCode;
  }
}


class_alias(ShellTask::class, 'Google_Service_Dataflow_ShellTask');
