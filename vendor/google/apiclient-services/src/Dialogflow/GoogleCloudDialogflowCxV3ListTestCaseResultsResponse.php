<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListTestCaseResultsResponse extends \Google\Collection
{
  protected $collection_key = 'testCaseResults';
  
  public $nextPageToken;
  protected $testCaseResultsType = GoogleCloudDialogflowCxV3TestCaseResult::class;
  protected $testCaseResultsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(GoogleCloudDialogflowCxV3ListTestCaseResultsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListTestCaseResultsResponse');
