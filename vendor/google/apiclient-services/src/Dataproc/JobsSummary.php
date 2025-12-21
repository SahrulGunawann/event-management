<?php


namespace Google\Service\Dataproc;

class JobsSummary extends \Google\Collection
{
  protected $collection_key = 'attempts';
  
  public $activeJobs;
  
  public $applicationId;
  protected $attemptsType = ApplicationAttemptInfo::class;
  protected $attemptsDataType = 'array';
  
  public $completedJobs;
  
  public $failedJobs;
  
  public $schedulingMode;

  
  public function setActiveJobs($activeJobs)
  {
    $this->activeJobs = $activeJobs;
  }
  
  public function getActiveJobs()
  {
    return $this->activeJobs;
  }
  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setAttempts($attempts)
  {
    $this->attempts = $attempts;
  }
  
  public function getAttempts()
  {
    return $this->attempts;
  }
  
  public function setCompletedJobs($completedJobs)
  {
    $this->completedJobs = $completedJobs;
  }
  
  public function getCompletedJobs()
  {
    return $this->completedJobs;
  }
  
  public function setFailedJobs($failedJobs)
  {
    $this->failedJobs = $failedJobs;
  }
  
  public function getFailedJobs()
  {
    return $this->failedJobs;
  }
  
  public function setSchedulingMode($schedulingMode)
  {
    $this->schedulingMode = $schedulingMode;
  }
  
  public function getSchedulingMode()
  {
    return $this->schedulingMode;
  }
}


class_alias(JobsSummary::class, 'Google_Service_Dataproc_JobsSummary');
