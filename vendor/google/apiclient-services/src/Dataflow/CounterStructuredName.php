<?php


namespace Google\Service\Dataflow;

class CounterStructuredName extends \Google\Model
{
  
  public const ORIGIN_SYSTEM = 'SYSTEM';
  
  public const ORIGIN_USER = 'USER';
  
  public const PORTION_ALL = 'ALL';
  
  public const PORTION_KEY = 'KEY';
  
  public const PORTION_VALUE = 'VALUE';
  
  public $componentStepName;
  
  public $executionStepName;
  
  public $inputIndex;
  
  public $name;
  
  public $origin;
  
  public $originNamespace;
  
  public $originalRequestingStepName;
  
  public $originalStepName;
  
  public $portion;
  
  public $workerId;

  
  public function setComponentStepName($componentStepName)
  {
    $this->componentStepName = $componentStepName;
  }
  
  public function getComponentStepName()
  {
    return $this->componentStepName;
  }
  
  public function setExecutionStepName($executionStepName)
  {
    $this->executionStepName = $executionStepName;
  }
  
  public function getExecutionStepName()
  {
    return $this->executionStepName;
  }
  
  public function setInputIndex($inputIndex)
  {
    $this->inputIndex = $inputIndex;
  }
  
  public function getInputIndex()
  {
    return $this->inputIndex;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
  
  public function setOriginNamespace($originNamespace)
  {
    $this->originNamespace = $originNamespace;
  }
  
  public function getOriginNamespace()
  {
    return $this->originNamespace;
  }
  
  public function setOriginalRequestingStepName($originalRequestingStepName)
  {
    $this->originalRequestingStepName = $originalRequestingStepName;
  }
  
  public function getOriginalRequestingStepName()
  {
    return $this->originalRequestingStepName;
  }
  
  public function setOriginalStepName($originalStepName)
  {
    $this->originalStepName = $originalStepName;
  }
  
  public function getOriginalStepName()
  {
    return $this->originalStepName;
  }
  
  public function setPortion($portion)
  {
    $this->portion = $portion;
  }
  
  public function getPortion()
  {
    return $this->portion;
  }
  
  public function setWorkerId($workerId)
  {
    $this->workerId = $workerId;
  }
  
  public function getWorkerId()
  {
    return $this->workerId;
  }
}


class_alias(CounterStructuredName::class, 'Google_Service_Dataflow_CounterStructuredName');
