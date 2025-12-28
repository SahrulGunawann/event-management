<?php


namespace Google\Service\CloudDeploy;

class VerifyJobRun extends \Google\Model
{
  
  public const FAILURE_CAUSE_FAILURE_CAUSE_UNSPECIFIED = 'FAILURE_CAUSE_UNSPECIFIED';
  
  public const FAILURE_CAUSE_CLOUD_BUILD_UNAVAILABLE = 'CLOUD_BUILD_UNAVAILABLE';
  
  public const FAILURE_CAUSE_EXECUTION_FAILED = 'EXECUTION_FAILED';
  
  public const FAILURE_CAUSE_DEADLINE_EXCEEDED = 'DEADLINE_EXCEEDED';
  
  public const FAILURE_CAUSE_VERIFICATION_CONFIG_NOT_FOUND = 'VERIFICATION_CONFIG_NOT_FOUND';
  
  public const FAILURE_CAUSE_CLOUD_BUILD_REQUEST_FAILED = 'CLOUD_BUILD_REQUEST_FAILED';
  
  public $artifactUri;
  
  public $build;
  
  public $eventLogPath;
  
  public $failureCause;
  
  public $failureMessage;

  
  public function setArtifactUri($artifactUri)
  {
    $this->artifactUri = $artifactUri;
  }
  
  public function getArtifactUri()
  {
    return $this->artifactUri;
  }
  
  public function setBuild($build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setEventLogPath($eventLogPath)
  {
    $this->eventLogPath = $eventLogPath;
  }
  
  public function getEventLogPath()
  {
    return $this->eventLogPath;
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


class_alias(VerifyJobRun::class, 'Google_Service_CloudDeploy_VerifyJobRun');
