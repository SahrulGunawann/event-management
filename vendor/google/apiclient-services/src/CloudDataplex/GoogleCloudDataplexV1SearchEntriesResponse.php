<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1SearchEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $resultsType = GoogleCloudDataplexV1SearchEntriesResult::class;
  protected $resultsDataType = 'array';
  
  public $totalSize;
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(GoogleCloudDataplexV1SearchEntriesResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1SearchEntriesResponse');
