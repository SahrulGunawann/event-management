<?php


namespace Google\Service\CloudTalentSolution;

class BatchDeleteJobsResponse extends \Google\Collection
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


class_alias(BatchDeleteJobsResponse::class, 'Google_Service_CloudTalentSolution_BatchDeleteJobsResponse');
