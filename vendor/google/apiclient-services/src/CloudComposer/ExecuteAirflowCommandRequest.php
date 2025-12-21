<?php


namespace Google\Service\CloudComposer;

class ExecuteAirflowCommandRequest extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $command;
  
  public $parameters;
  
  public $subcommand;

  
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
  
  public function setSubcommand($subcommand)
  {
    $this->subcommand = $subcommand;
  }
  
  public function getSubcommand()
  {
    return $this->subcommand;
  }
}


class_alias(ExecuteAirflowCommandRequest::class, 'Google_Service_CloudComposer_ExecuteAirflowCommandRequest');
