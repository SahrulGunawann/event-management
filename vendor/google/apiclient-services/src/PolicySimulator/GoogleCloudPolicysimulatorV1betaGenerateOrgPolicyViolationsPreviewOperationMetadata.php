<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1betaGenerateOrgPolicyViolationsPreviewOperationMetadata extends \Google\Model
{
  
  public const STATE_PREVIEW_STATE_UNSPECIFIED = 'PREVIEW_STATE_UNSPECIFIED';
  
  public const STATE_PREVIEW_PENDING = 'PREVIEW_PENDING';
  
  public const STATE_PREVIEW_RUNNING = 'PREVIEW_RUNNING';
  
  public const STATE_PREVIEW_SUCCEEDED = 'PREVIEW_SUCCEEDED';
  
  public const STATE_PREVIEW_FAILED = 'PREVIEW_FAILED';
  
  public $requestTime;
  
  public $resourcesFound;
  
  public $resourcesPending;
  
  public $resourcesScanned;
  
  public $startTime;
  
  public $state;

  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
  
  public function setResourcesFound($resourcesFound)
  {
    $this->resourcesFound = $resourcesFound;
  }
  
  public function getResourcesFound()
  {
    return $this->resourcesFound;
  }
  
  public function setResourcesPending($resourcesPending)
  {
    $this->resourcesPending = $resourcesPending;
  }
  
  public function getResourcesPending()
  {
    return $this->resourcesPending;
  }
  
  public function setResourcesScanned($resourcesScanned)
  {
    $this->resourcesScanned = $resourcesScanned;
  }
  
  public function getResourcesScanned()
  {
    return $this->resourcesScanned;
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
}


class_alias(GoogleCloudPolicysimulatorV1betaGenerateOrgPolicyViolationsPreviewOperationMetadata::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1betaGenerateOrgPolicyViolationsPreviewOperationMetadata');
