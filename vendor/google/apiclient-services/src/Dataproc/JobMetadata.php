<?php


namespace Google\Service\Dataproc;

class JobMetadata extends \Google\Model
{
  
  public $jobId;
  
  public $operationType;
  
  public $startTime;
  protected $statusType = JobStatus::class;
  protected $statusDataType = '';

  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStatus(JobStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(JobMetadata::class, 'Google_Service_Dataproc_JobMetadata');
