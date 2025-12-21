<?php


namespace Google\Service\CloudDeploy;

class PostdeployJobRun extends \Google\Model
{
  
  public const FAILURE_CAUSE_FAILURE_CAUSE_UNSPECIFIED = 'FAILURE_CAUSE_UNSPECIFIED';
  
  public const FAILURE_CAUSE_CLOUD_BUILD_UNAVAILABLE = 'CLOUD_BUILD_UNAVAILABLE';
  
  public const FAILURE_CAUSE_EXECUTION_FAILED = 'EXECUTION_FAILED';
  
  public const FAILURE_CAUSE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const FAILURE_CAUSE_CLOUD_BUILD_REQUEST_FAILED = 'CLOUD_BUILD_REQUEST_FAILED';
  
  public $build;
  
  public $failureCause;
  
  public $failureMessage;

  
  public function setBuild($build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setFailureCause($failureCause)
  {
    $this->failureCause = $failureCause;
  }
  
  public function getFailureCause()
  {
    return $this->failureCause;
  }
  
  public function setFailureMessage($failureMessage)
  {
    $this->failureMessage = $failureMessage;
  }
  
  public function getFailureMessage()
  {
    return $this->failureMessage;
  }
}


class_alias(PostdeployJobRun::class, 'Google_Service_CloudDeploy_PostdeployJobRun');
