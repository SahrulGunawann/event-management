<?php


namespace Google\Service\Dataflow;

class MapTask extends \Google\Collection
{
  protected $collection_key = 'instructions';
  
  public $counterPrefix;
  protected $instructionsType = ParallelInstruction::class;
  protected $instructionsDataType = 'array';
  
  public $stageName;
  
  public $systemName;

  
  public function setCounterPrefix($counterPrefix)
  {
    $this->counterPrefix = $counterPrefix;
  }
  
  public function getCounterPrefix()
  {
    return $this->counterPrefix;
  }
  
  public function setInstructions($instructions)
  {
    $this->instructions = $instructions;
  }
  
  public function getInstructions()
  {
    return $this->instructions;
  }
  
  public function setStageName($stageName)
  {
    $this->stageName = $stageName;
  }
  
  public function getStageName()
  {
    return $this->stageName;
  }
  
  public function setSystemName($systemName)
  {
    $this->systemName = $systemName;
  }
  
  public function getSystemName()
  {
    return $this->systemName;
  }
}


class_alias(MapTask::class, 'Google_Service_Dataflow_MapTask');
