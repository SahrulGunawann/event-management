<?php


namespace Google\Service\Dataproc;

class SummarizeSessionSparkApplicationJobsResponse extends \Google\Model
{
  protected $jobsSummaryType = JobsSummary::class;
  protected $jobsSummaryDataType = '';

  
  public function setJobsSummary(JobsSummary $jobsSummary)
  {
    $this->jobsSummary = $jobsSummary;
  }
  
  public function getJobsSummary()
  {
    return $this->jobsSummary;
  }
}


class_alias(SummarizeSessionSparkApplicationJobsResponse::class, 'Google_Service_Dataproc_SummarizeSessionSparkApplicationJobsResponse');
