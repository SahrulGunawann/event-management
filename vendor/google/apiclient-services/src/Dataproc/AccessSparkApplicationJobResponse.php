<?php


namespace Google\Service\Dataproc;

class AccessSparkApplicationJobResponse extends \Google\Model
{
  protected $jobDataType = JobData::class;
  protected $jobDataDataType = '';

  
  public function setJobData(JobData $jobData)
  {
    $this->jobData = $jobData;
  }
  
  public function getJobData()
  {
    return $this->jobData;
  }
}


class_alias(AccessSparkApplicationJobResponse::class, 'Google_Service_Dataproc_AccessSparkApplicationJobResponse');
