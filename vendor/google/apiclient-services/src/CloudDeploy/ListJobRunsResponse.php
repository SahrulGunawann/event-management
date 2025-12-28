<?php


namespace Google\Service\CloudDeploy;

class ListJobRunsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $jobRunsType = JobRun::class;
  protected $jobRunsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setJobRuns($jobRuns)
  {
    $this->jobRuns = $jobRuns;
  }
  
  public function getJobRuns()
  {
    return $this->jobRuns;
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


class_alias(ListJobRunsResponse::class, 'Google_Service_CloudDeploy_ListJobRunsResponse');
