<?php


namespace Google\Service\WorkloadManager;

class ListEvaluationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $evaluationsType = Evaluation::class;
  protected $evaluationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setEvaluations($evaluations)
  {
    $this->evaluations = $evaluations;
  }
  
  public function getEvaluations()
  {
    return $this->evaluations;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(ListEvaluationsResponse::class, 'Google_Service_WorkloadManager_ListEvaluationsResponse');
