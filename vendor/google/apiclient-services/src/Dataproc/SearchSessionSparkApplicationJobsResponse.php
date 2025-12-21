<?php


namespace Google\Service\Dataproc;

class SearchSessionSparkApplicationJobsResponse extends \Google\Collection
{
  protected $collection_key = 'sparkApplicationJobs';
  
  public $nextPageToken;
  protected $sparkApplicationJobsType = JobData::class;
  protected $sparkApplicationJobsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSparkApplicationJobs($sparkApplicationJobs)
  {
    $this->sparkApplicationJobs = $sparkApplicationJobs;
  }
  
  public function getSparkApplicationJobs()
  {
    return $this->sparkApplicationJobs;
  }
}


class_alias(SearchSessionSparkApplicationJobsResponse::class, 'Google_Service_Dataproc_SearchSessionSparkApplicationJobsResponse');
