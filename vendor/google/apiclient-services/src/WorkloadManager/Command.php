<?php


namespace Google\Service\WorkloadManager;

class Command extends \Google\Model
{
  protected $agentCommandType = AgentCommand::class;
  protected $agentCommandDataType = '';
  protected $shellCommandType = ShellCommand::class;
  protected $shellCommandDataType = '';

  
  public function setAgentCommand(AgentCommand $agentCommand)
  {
    $this->agentCommand = $agentCommand;
  }
  
  public function getAgentCommand()
  {
    return $this->agentCommand;
  }
  
  public function setShellCommand(ShellCommand $shellCommand)
  {
    $this->shellCommand = $shellCommand;
  }
  
  public function getShellCommand()
  {
    return $this->shellCommand;
  }
}


class_alias(Command::class, 'Google_Service_WorkloadManager_Command');
