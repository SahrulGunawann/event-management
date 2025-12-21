<?php


namespace Google\Service\Dataproc;

class SubmitJobRequest extends \Google\Model
{
  protected $jobType = Job::class;
  protected $jobDataType = '';
  
  public $requestId;

  
  public function setJob(Job $job)
  {
    $this->job = $job;
  }
  
  public function getJob()
  {
    return $this->job;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(SubmitJobRequest::class, 'Google_Service_Dataproc_SubmitJobRequest');
