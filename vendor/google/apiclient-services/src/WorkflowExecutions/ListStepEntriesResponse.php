<?php


namespace Google\Service\WorkflowExecutions;

class ListStepEntriesResponse extends \Google\Collection
{
  protected $collection_key = 'stepEntries';
  
  public $nextPageToken;
  protected $stepEntriesType = StepEntry::class;
  protected $stepEntriesDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setStepEntries($stepEntries)
  {
    $this->stepEntries = $stepEntries;
  }
  
  public function getStepEntries()
  {
    return $this->stepEntries;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(ListStepEntriesResponse::class, 'Google_Service_WorkflowExecutions_ListStepEntriesResponse');
