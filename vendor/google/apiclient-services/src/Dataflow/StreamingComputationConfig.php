<?php


namespace Google\Service\Dataflow;

class StreamingComputationConfig extends \Google\Collection
{
  protected $collection_key = 'instructions';
  
  public $computationId;
  protected $instructionsType = ParallelInstruction::class;
  protected $instructionsDataType = 'array';
  
  public $stageName;
  
  public $systemName;
  
  public $transformUserNameToStateFamily;

  
  public function setComputationId($computationId)
  {
    $this->computationId = $computationId;
  }
  
  public function getComputationId()
  {
    return $this->computationId;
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
  
  public function setTransformUserNameToStateFamily($transformUserNameToStateFamily)
  {
    $this->transformUserNameToStateFamily = $transformUserNameToStateFamily;
  }
  
  public function getTransformUserNameToStateFamily()
  {
    return $this->transformUserNameToStateFamily;
  }
}


class_alias(StreamingComputationConfig::class, 'Google_Service_Dataflow_StreamingComputationConfig');
