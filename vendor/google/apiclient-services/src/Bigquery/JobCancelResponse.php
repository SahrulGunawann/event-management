<?php


namespace Google\Service\Bigquery;

class JobCancelResponse extends \Google\Model
{
  protected $jobType = Job::class;
  protected $jobDataType = '';
  
  public $kind;

  
  public function setJob(Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(JobCancelResponse::class, 'Google_Service_Bigquery_JobCancelResponse');
