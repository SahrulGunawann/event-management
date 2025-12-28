<?php


namespace Google\Service\Compute;

class FutureResourcesSpec extends \Google\Model
{
  
  public const DEPLOYMENT_TYPE_DENSE = 'DENSE';
  public const DEPLOYMENT_TYPE_DEPLOYMENT_TYPE_UNSPECIFIED = 'DEPLOYMENT_TYPE_UNSPECIFIED';
  
  public $deploymentType;
  protected $locationPolicyType = FutureResourcesSpecLocationPolicy::class;
  protected $locationPolicyDataType = '';
  protected $targetResourcesType = FutureResourcesSpecTargetResources::class;
  protected $targetResourcesDataType = '';
  protected $timeRangeSpecType = FlexibleTimeRange::class;
  protected $timeRangeSpecDataType = '';

  
  public function setDeploymentType($deploymentType)
  {
    $this->deploymentType = $deploymentType;
  }
  
  public function getDeploymentType()
  {
    return $this->deploymentType;
  }
  
  public function setLocationPolicy(FutureResourcesSpecLocationPolicy $locationPolicy)
  {
    $this->locationPolicy = $locationPolicy;
  }
  
  public function getLocationPolicy()
  {
    return $this->locationPolicy;
  }
  
  public function setTargetResources(FutureResourcesSpecTargetResources $targetResources)
  {
    $this->targetResources = $targetResources;
  }
  
  public function getTargetResources()
  {
    return $this->targetResources;
  }
  
  public function setTimeRangeSpec(FlexibleTimeRange $timeRangeSpec)
  {
    $this->timeRangeSpec = $timeRangeSpec;
  }
  
  public function getTimeRangeSpec()
  {
    return $this->timeRangeSpec;
  }
}


class_alias(FutureResourcesSpec::class, 'Google_Service_Compute_FutureResourcesSpec');
