<?php


namespace Google\Service\CloudDeploy;

class RetryJobRequest extends \Google\Collection
{
  protected $collection_key = 'overrideDeployPolicy';
  
  public $jobId;
  
  public $overrideDeployPolicy;
  
  public $phaseId;

  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setOverrideDeployPolicy($overrideDeployPolicy)
  {
    $this->overrideDeployPolicy = $overrideDeployPolicy;
  }
  
  public function getOverrideDeployPolicy()
  {
    return $this->overrideDeployPolicy;
  }
  
  public function setPhaseId($phaseId)
  {
    $this->phaseId = $phaseId;
  }
  
  public function getPhaseId()
  {
    return $this->phaseId;
  }
}


class_alias(RetryJobRequest::class, 'Google_Service_CloudDeploy_RetryJobRequest');
