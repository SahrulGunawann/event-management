<?php


namespace Google\Service\ToolResults;

class Execution extends \Google\Collection
{
  
  public const STATE_unknownState = 'unknownState';
  
  public const STATE_pending = 'pending';
  
  public const STATE_inProgress = 'inProgress';
  
  public const STATE_complete = 'complete';
  protected $collection_key = 'dimensionDefinitions';
  protected $completionTimeType = Timestamp::class;
  protected $completionTimeDataType = '';
  protected $creationTimeType = Timestamp::class;
  protected $creationTimeDataType = '';
  protected $dimensionDefinitionsType = MatrixDimensionDefinition::class;
  protected $dimensionDefinitionsDataType = 'array';
  
  public $executionId;
  protected $outcomeType = Outcome::class;
  protected $outcomeDataType = '';
  protected $specificationType = Specification::class;
  protected $specificationDataType = '';
  
  public $state;
  
  public $testExecutionMatrixId;

  
  public function setCompletionTime(Timestamp $completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setCreationTime(Timestamp $creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setDimensionDefinitions($dimensionDefinitions)
  {
    $this->dimensionDefinitions = $dimensionDefinitions;
  }
  
  public function getDimensionDefinitions()
  {
    return $this->dimensionDefinitions;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setOutcome(Outcome $outcome)
  {
    $this->outcome = $outcome;
  }
  
  public function getOutcome()
  {
    return $this->outcome;
  }
  
  public function setSpecification(Specification $specification)
  {
    $this->specification = $specification;
  }
  
  public function getSpecification()
  {
    return $this->specification;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTestExecutionMatrixId($testExecutionMatrixId)
  {
    $this->testExecutionMatrixId = $testExecutionMatrixId;
  }
  
  public function getTestExecutionMatrixId()
  {
    return $this->testExecutionMatrixId;
  }
}


class_alias(Execution::class, 'Google_Service_ToolResults_Execution');
