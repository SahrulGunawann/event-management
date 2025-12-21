<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1ContinuousTestResult extends \Google\Collection
{
  
  public const RESULT_AGGREGATED_TEST_RESULT_UNSPECIFIED = 'AGGREGATED_TEST_RESULT_UNSPECIFIED';
  
  public const RESULT_PASSED = 'PASSED';
  
  public const RESULT_FAILED = 'FAILED';
  protected $collection_key = 'testCaseResults';
  
  public $name;
  
  public $result;
  
  public $runTime;
  
  public $testCaseResults;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setRunTime($runTime)
  {
    $this->runTime = $runTime;
  }
  
  public function getRunTime()
  {
    return $this->runTime;
  }
  
  public function setTestCaseResults($testCaseResults)
  {
    $this->testCaseResults = $testCaseResults;
  }
  
  public function getTestCaseResults()
  {
    return $this->testCaseResults;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1ContinuousTestResult::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1ContinuousTestResult');
