<?php


namespace Google\Service\CloudTalentSolution;

class JobResult extends \Google\Model
{
  protected $jobType = Job::class;
  protected $jobDataType = '';
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setJob(Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(JobResult::class, 'Google_Service_CloudTalentSolution_JobResult');
