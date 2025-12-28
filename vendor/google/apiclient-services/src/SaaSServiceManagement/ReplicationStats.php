<?php


namespace Google\Service\SaaSServiceManagement;

class ReplicationStats extends \Google\Collection
{
  protected $collection_key = 'retryCount';
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
  public $failedResources;
  
  public $finishedResources;
  
  public $pendingResources;
  
  public $retryCount;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setFailedResources($failedResources)
  {
    $this->failedResources = $failedResources;
  }
  
  public function getFailedResources()
  {
    return $this->failedResources;
  }
  
  public function setFinishedResources($finishedResources)
  {
    $this->finishedResources = $finishedResources;
  }
  
  public function getFinishedResources()
  {
    return $this->finishedResources;
  }
  
  public function setPendingResources($pendingResources)
  {
    $this->pendingResources = $pendingResources;
  }
  
  public function getPendingResources()
  {
    return $this->pendingResources;
  }
  
  public function setRetryCount($retryCount)
  {
    $this->retryCount = $retryCount;
  }
  
  public function getRetryCount()
  {
    return $this->retryCount;
  }
}


class_alias(ReplicationStats::class, 'Google_Service_SaaSServiceManagement_ReplicationStats');
