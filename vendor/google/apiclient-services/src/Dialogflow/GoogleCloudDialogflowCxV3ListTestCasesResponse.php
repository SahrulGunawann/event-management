<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListTestCasesResponse extends \Google\Collection
{
  protected $collection_key = 'testCases';
  
  public $nextPageToken;
  protected $testCasesType = GoogleCloudDialogflowCxV3TestCase::class;
  protected $testCasesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(GoogleCloudDialogflowCxV3ListTestCasesResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListTestCasesResponse');
