<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1alphaGenerateOrgPolicyViolationsPreviewOperationMetadata extends \Google\Model
{
  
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


class_alias(GoogleCloudPolicysimulatorV1alphaGenerateOrgPolicyViolationsPreviewOperationMetadata::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1alphaGenerateOrgPolicyViolationsPreviewOperationMetadata');
