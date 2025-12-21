<?php


namespace Google\Service\DatabaseMigrationService;

class SearchBackgroundJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $jobsType = BackgroundJobLogEntry::class;
  protected $jobsDataType = 'array';

  
  public function setJobs($jobs)
  {
    $this->jobs = $jobs;
  }
  
  public function getJobs()
  {
    return $this->jobs;
  }
}


class_alias(SearchBackgroundJobsResponse::class, 'Google_Service_DatabaseMigrationService_SearchBackgroundJobsResponse');
