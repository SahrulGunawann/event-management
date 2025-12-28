<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1JobEvent extends \Google\Model
{
  
  public const EXECUTION_TRIGGER_EXECUTION_TRIGGER_UNSPECIFIED = 'EXECUTION_TRIGGER_UNSPECIFIED';
  
  public const EXECUTION_TRIGGER_TASK_CONFIG = 'TASK_CONFIG';
  
  public const EXECUTION_TRIGGER_RUN_REQUEST = 'RUN_REQUEST';
  
  public const SERVICE_SERVICE_UNSPECIFIED = 'SERVICE_UNSPECIFIED';
  
  public const SERVICE_DATAPROC = 'DATAPROC';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_ABORTED = 'ABORTED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_SPARK = 'SPARK';
  
  public const TYPE_NOTEBOOK = 'NOTEBOOK';
  
  public $endTime;
  
  public $executionTrigger;
  
  public $jobId;
  
  public $message;
  
  public $retries;
  
  public $service;
  
  public $serviceJob;
  
  public $startTime;
  
  public $state;
  
  public $type;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setExecutionTrigger($executionTrigger)
  {
    $this->executionTrigger = $executionTrigger;
  }
  
  public function getExecutionTrigger()
  {
    return $this->executionTrigger;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setRetries($retries)
  {
    $this->retries = $retries;
  }
  
  public function getRetries()
  {
    return $this->retries;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setServiceJob($serviceJob)
  {
    $this->serviceJob = $serviceJob;
  }
  
  public function getServiceJob()
  {
    return $this->serviceJob;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDataplexV1JobEvent::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1JobEvent');
