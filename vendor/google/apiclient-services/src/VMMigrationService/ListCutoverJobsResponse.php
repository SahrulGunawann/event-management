<?php


namespace Google\Service\VMMigrationService;

class ListCutoverJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $cutoverJobsType = CutoverJob::class;
  protected $cutoverJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCutoverJobs($cutoverJobs)
  {
    $this->cutoverJobs = $cutoverJobs;
  }
  
  public function getCutoverJobs()
  {
    return $this->cutoverJobs;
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


class_alias(ListCutoverJobsResponse::class, 'Google_Service_VMMigrationService_ListCutoverJobsResponse');
