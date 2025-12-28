<?php


namespace Google\Service\CloudTalentSolution;

class BatchCreateJobsRequest extends \Google\Collection
{
  protected $collection_key = 'jobs';
  protected $jobsType = Job::class;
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


class_alias(BatchCreateJobsRequest::class, 'Google_Service_CloudTalentSolution_BatchCreateJobsRequest');
