<?php


namespace Google\Service\WorkloadManager;

class AgentCommand extends \Google\Model
{
  
  public $command;
  
  public $parameters;

  
  public function setCommand($command)
  {
    $this->command = $command;
  }
  
  public function getCommand()
  {
    return $this->command;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(AgentCommand::class, 'Google_Service_WorkloadManager_AgentCommand');
