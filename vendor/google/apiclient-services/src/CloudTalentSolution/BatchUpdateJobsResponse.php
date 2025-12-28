<?php


namespace Google\Service\CloudTalentSolution;

class BatchUpdateJobsResponse extends \Google\Collection
{
  protected $collection_key = 'jobResults';
  protected $jobResultsType = JobResult::class;
  protected $jobResultsDataType = 'array';

  
  public function setJobResults($jobResults)
  {
    $this->jobResults = $jobResults;
  }
  
  public function getJobResults()
  {
    return $this->jobResults;
  }
}


class_alias(BatchUpdateJobsResponse::class, 'Google_Service_CloudTalentSolution_BatchUpdateJobsResponse');
