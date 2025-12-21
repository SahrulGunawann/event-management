<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaExecuteTestCaseResponse extends \Google\Collection
{
  
  public const TEST_EXECUTION_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const TEST_EXECUTION_STATE_PASSED = 'PASSED';
  
  public const TEST_EXECUTION_STATE_FAILED = 'FAILED';
  protected $collection_key = 'assertionResults';
  protected $assertionResultsType = GoogleCloudIntegrationsV1alphaAssertionResult::class;
  protected $assertionResultsDataType = 'array';
  
  public $executionId;
  
  public $outputParameters;
  
  public $testExecutionState;

  
  public function setAssertionResults($assertionResults)
  {
    $this->assertionResults = $assertionResults;
  }
  
  public function getAssertionResults()
  {
    return $this->assertionResults;
  }
  
  public function setExecutionId($executionId)
  {
    $this->executionId = $executionId;
  }
  
  public function getExecutionId()
  {
    return $this->executionId;
  }
  
  public function setOutputParameters($outputParameters)
  {
    $this->outputParameters = $outputParameters;
  }
  
  public function getOutputParameters()
  {
    return $this->outputParameters;
  }
  
  public function setTestExecutionState($testExecutionState)
  {
    $this->testExecutionState = $testExecutionState;
  }
  
  public function getTestExecutionState()
  {
    return $this->testExecutionState;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaExecuteTestCaseResponse::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaExecuteTestCaseResponse');
