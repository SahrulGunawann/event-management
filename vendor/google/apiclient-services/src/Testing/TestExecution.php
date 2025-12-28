<?php


namespace Google\Service\Testing;

class TestExecution extends \Google\Model
{
  
  public const STATE_TEST_STATE_UNSPECIFIED = 'TEST_STATE_UNSPECIFIED';
  
  public const STATE_VALIDATING = 'VALIDATING';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_FINISHED = 'FINISHED';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_UNSUPPORTED_ENVIRONMENT = 'UNSUPPORTED_ENVIRONMENT';
  
  public const STATE_INCOMPATIBLE_ENVIRONMENT = 'INCOMPATIBLE_ENVIRONMENT';
  
  public const STATE_INCOMPATIBLE_ARCHITECTURE = 'INCOMPATIBLE_ARCHITECTURE';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_INVALID = 'INVALID';
  protected $environmentType = Environment::class;
  protected $environmentDataType = '';
  
  public $id;
  
  public $matrixId;
  
  public $projectId;
  protected $shardType = Shard::class;
  protected $shardDataType = '';
  
  public $state;
  protected $testDetailsType = TestDetails::class;
  protected $testDetailsDataType = '';
  protected $testSpecificationType = TestSpecification::class;
  protected $testSpecificationDataType = '';
  
  public $timestamp;
  protected $toolResultsStepType = ToolResultsStep::class;
  protected $toolResultsStepDataType = '';

  
  public function setEnvironment(Environment $environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setMatrixId($matrixId)
  {
    $this->matrixId = $matrixId;
  }
  
  public function getMatrixId()
  {
    return $this->matrixId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setShard(Shard $shard)
  {
    $this->shard = $shard;
  }
  
  public function getShard()
  {
    return $this->shard;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTestDetails(TestDetails $testDetails)
  {
    $this->testDetails = $testDetails;
  }
  
  public function getTestDetails()
  {
    return $this->testDetails;
  }
  
  public function setTestSpecification(TestSpecification $testSpecification)
  {
    $this->testSpecification = $testSpecification;
  }
  
  public function getTestSpecification()
  {
    return $this->testSpecification;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  
  public function setToolResultsStep(ToolResultsStep $toolResultsStep)
  {
    $this->toolResultsStep = $toolResultsStep;
  }
  
  public function getToolResultsStep()
  {
    return $this->toolResultsStep;
  }
}


class_alias(TestExecution::class, 'Google_Service_Testing_TestExecution');
