<?php


namespace Google\Service\Dataproc;

class RddOperationNode extends \Google\Model
{
  public const OUTPUT_DETERMINISTIC_LEVEL_DETERMINISTIC_LEVEL_UNSPECIFIED = 'DETERMINISTIC_LEVEL_UNSPECIFIED';
  public const OUTPUT_DETERMINISTIC_LEVEL_DETERMINISTIC_LEVEL_DETERMINATE = 'DETERMINISTIC_LEVEL_DETERMINATE';
  public const OUTPUT_DETERMINISTIC_LEVEL_DETERMINISTIC_LEVEL_UNORDERED = 'DETERMINISTIC_LEVEL_UNORDERED';
  public const OUTPUT_DETERMINISTIC_LEVEL_DETERMINISTIC_LEVEL_INDETERMINATE = 'DETERMINISTIC_LEVEL_INDETERMINATE';
  
  public $barrier;
  
  public $cached;
  
  public $callsite;
  
  public $name;
  
  public $nodeId;
  
  public $outputDeterministicLevel;

  
  public function setBarrier($barrier)
  {
    $this->barrier = $barrier;
  }
  
  public function getBarrier()
  {
    return $this->barrier;
  }
  
  public function setCached($cached)
  {
    $this->cached = $cached;
  }
  
  public function getCached()
  {
    return $this->cached;
  }
  
  public function setCallsite($callsite)
  {
    $this->callsite = $callsite;
  }
  
  public function getCallsite()
  {
    return $this->callsite;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodeId($nodeId)
  {
    $this->nodeId = $nodeId;
  }
  
  public function getNodeId()
  {
    return $this->nodeId;
  }
  
  public function setOutputDeterministicLevel($outputDeterministicLevel)
  {
    $this->outputDeterministicLevel = $outputDeterministicLevel;
  }
  
  public function getOutputDeterministicLevel()
  {
    return $this->outputDeterministicLevel;
  }
}


class_alias(RddOperationNode::class, 'Google_Service_Dataproc_RddOperationNode');
