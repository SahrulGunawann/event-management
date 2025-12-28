<?php


namespace Google\Service\WorkloadManager;

class ListExecutionResultsResponse extends \Google\Collection
{
  protected $collection_key = 'executionResults';
  protected $executionResultsType = ExecutionResult::class;
  protected $executionResultsDataType = 'array';
  
  public $nextPageToken;

  
  public function setExecutionResults($executionResults)
  {
    $this->executionResults = $executionResults;
  }
  
  public function getExecutionResults()
  {
    return $this->executionResults;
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


class_alias(ListExecutionResultsResponse::class, 'Google_Service_WorkloadManager_ListExecutionResultsResponse');
