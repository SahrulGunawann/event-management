<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1ListReplayResultsResponse extends \Google\Collection
{
  protected $collection_key = 'replayResults';
  
  public $nextPageToken;
  protected $replayResultsType = GoogleCloudPolicysimulatorV1ReplayResult::class;
  protected $replayResultsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReplayResults($replayResults)
  {
    $this->replayResults = $replayResults;
  }
  
  public function getReplayResults()
  {
    return $this->replayResults;
  }
}


class_alias(GoogleCloudPolicysimulatorV1ListReplayResultsResponse::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1ListReplayResultsResponse');
