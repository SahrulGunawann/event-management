<?php


namespace Google\Service\VMMigrationService;

class ListCloneJobsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $cloneJobsType = CloneJob::class;
  protected $cloneJobsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setCloneJobs($cloneJobs)
  {
    $this->cloneJobs = $cloneJobs;
  }
  
  public function getCloneJobs()
  {
    return $this->cloneJobs;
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


class_alias(ListCloneJobsResponse::class, 'Google_Service_VMMigrationService_ListCloneJobsResponse');
