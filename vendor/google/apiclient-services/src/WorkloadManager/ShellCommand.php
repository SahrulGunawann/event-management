<?php


namespace Google\Service\WorkloadManager;

class ShellCommand extends \Google\Model
{
  
  public $args;
  
  public $command;
  
  public $timeoutSeconds;

  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setTimeoutSeconds($timeoutSeconds)
  {
    $this->timeoutSeconds = $timeoutSeconds;
  }
  
  public function getTimeoutSeconds()
  {
    return $this->timeoutSeconds;
  }
}


class_alias(ShellCommand::class, 'Google_Service_WorkloadManager_ShellCommand');
