<?php


namespace Google\Service\Dataflow;

class ComputationTopology extends \Google\Collection
{
  protected $collection_key = 'stateFamilies';
  
  public $computationId;
  protected $inputsType = StreamLocation::class;
  protected $inputsDataType = 'array';
  protected $keyRangesType = KeyRangeLocation::class;
  protected $keyRangesDataType = 'array';
  protected $outputsType = StreamLocation::class;
  protected $outputsDataType = 'array';
  protected $stateFamiliesType = StateFamilyConfig::class;
  protected $stateFamiliesDataType = 'array';
  
  public $systemStageName;

  
  public function setComputationId($computationId)
  {
    $this->computationId = $computationId;
  }
  
  public function getComputationId()
  {
    return $this->computationId;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setKeyRanges($keyRanges)
  {
    $this->keyRanges = $keyRanges;
  }
  
  public function getKeyRanges()
  {
    return $this->keyRanges;
  }
  
  public function setOutputs($outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
  
  public function setStateFamilies($stateFamilies)
  {
    $this->stateFamilies = $stateFamilies;
  }
  
  public function getStateFamilies()
  {
    return $this->stateFamilies;
  }
  
  public function setSystemStageName($systemStageName)
  {
    $this->systemStageName = $systemStageName;
  }
  
  public function getSystemStageName()
  {
    return $this->systemStageName;
  }
}


class_alias(ComputationTopology::class, 'Google_Service_Dataflow_ComputationTopology');
