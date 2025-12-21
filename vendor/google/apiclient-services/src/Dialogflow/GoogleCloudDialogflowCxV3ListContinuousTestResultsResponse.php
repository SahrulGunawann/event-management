<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3ListContinuousTestResultsResponse extends \Google\Collection
{
  protected $collection_key = 'continuousTestResults';
  protected $continuousTestResultsType = GoogleCloudDialogflowCxV3ContinuousTestResult::class;
  protected $continuousTestResultsDataType = 'array';
  
  public $nextPageToken;

  
  public function setContinuousTestResults($continuousTestResults)
  {
    $this->continuousTestResults = $continuousTestResults;
  }
  
  public function getContinuousTestResults()
  {
    return $this->continuousTestResults;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudDialogflowCxV3ListContinuousTestResultsResponse::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3ListContinuousTestResultsResponse');
