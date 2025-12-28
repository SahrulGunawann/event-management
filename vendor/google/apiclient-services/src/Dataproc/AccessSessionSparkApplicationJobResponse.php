<?php


namespace Google\Service\Dataproc;

class AccessSessionSparkApplicationJobResponse extends \Google\Model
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


class_alias(AccessSessionSparkApplicationJobResponse::class, 'Google_Service_Dataproc_AccessSessionSparkApplicationJobResponse');
