<?php


namespace Google\Service\Gmail;

class ListThreadsResponse extends \Google\Collection
{
  protected $collection_key = 'threads';
  
  public $nextPageToken;
  
  public $resultSizeEstimate;
  protected $threadsType = Thread::class;
  protected $threadsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResultSizeEstimate($resultSizeEstimate)
  {
    $this->resultSizeEstimate = $resultSizeEstimate;
  }
  
  public function getResultSizeEstimate()
  {
    return $this->resultSizeEstimate;
  }
  
  public function setThreads($threads)
  {
    $this->threads = $threads;
  }
  
  public function getThreads()
  {
    return $this->threads;
  }
}


class_alias(ListThreadsResponse::class, 'Google_Service_Gmail_ListThreadsResponse');
