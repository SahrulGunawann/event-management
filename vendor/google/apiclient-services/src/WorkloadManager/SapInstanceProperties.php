<?php


namespace Google\Service\WorkloadManager;

class SapInstanceProperties extends \Google\Collection
{
  protected $collection_key = 'numbers';
  protected $agentStatesType = AgentStates::class;
  protected $agentStatesDataType = '';
  
  public $numbers;

  
  public function setAgentStates(AgentStates $agentStates)
  {
    $this->agentStates = $agentStates;
  }
  
  public function getAgentStates()
  {
    return $this->agentStates;
  }
  
  public function setNumbers($numbers)
  {
    $this->numbers = $numbers;
  }
  
  public function getNumbers()
  {
    return $this->numbers;
  }
}


class_alias(SapInstanceProperties::class, 'Google_Service_WorkloadManager_SapInstanceProperties');
