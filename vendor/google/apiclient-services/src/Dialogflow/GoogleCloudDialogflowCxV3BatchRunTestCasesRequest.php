<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3BatchRunTestCasesRequest extends \Google\Collection
{
  protected $collection_key = 'testCases';
  
  public $environment;
  
  public $testCases;

  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setTestCases($testCases)
  {
    $this->testCases = $testCases;
  }
  
  public function getTestCases()
  {
    return $this->testCases;
  }
}


class_alias(GoogleCloudDialogflowCxV3BatchRunTestCasesRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3BatchRunTestCasesRequest');
