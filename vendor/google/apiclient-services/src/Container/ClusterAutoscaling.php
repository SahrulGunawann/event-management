<?php


namespace Google\Service\Container;

class ClusterAutoscaling extends \Google\Collection
{
  
  public const AUTOSCALING_PROFILE_PROFILE_UNSPECIFIED = 'PROFILE_UNSPECIFIED';
  
  public const AUTOSCALING_PROFILE_OPTIMIZE_UTILIZATION = 'OPTIMIZE_UTILIZATION';
  
  public const AUTOSCALING_PROFILE_BALANCED = 'BALANCED';
  protected $collection_key = 'resourceLimits';
  
  public $autoprovisioningLocations;
  protected $autoprovisioningNodePoolDefaultsType = AutoprovisioningNodePoolDefaults::class;
  protected $autoprovisioningNodePoolDefaultsDataType = '';
  
  public $autoscalingProfile;
  protected $defaultComputeClassConfigType = DefaultComputeClassConfig::class;
  protected $defaultComputeClassConfigDataType = '';
  
  public $enableNodeAutoprovisioning;
  protected $resourceLimitsType = ResourceLimit::class;
  protected $resourceLimitsDataType = 'array';

  
  public function setAutoprovisioningLocations($autoprovisioningLocations)
  {
    $this->autoprovisioningLocations = $autoprovisioningLocations;
  }
  
  public function getAutoprovisioningLocations()
  {
    return $this->autoprovisioningLocations;
  }
  
  public function setAutoprovisioningNodePoolDefaults(AutoprovisioningNodePoolDefaults $autoprovisioningNodePoolDefaults)
  {
    $this->autoprovisioningNodePoolDefaults = $autoprovisioningNodePoolDefaults;
  }
  
  public function getAutoprovisioningNodePoolDefaults()
  {
    return $this->autoprovisioningNodePoolDefaults;
  }
  
  public function setAutoscalingProfile($autoscalingProfile)
  {
    $this->autoscalingProfile = $autoscalingProfile;
  }
  
  public function getAutoscalingProfile()
  {
    return $this->autoscalingProfile;
  }
  
  public function setDefaultComputeClassConfig(DefaultComputeClassConfig $defaultComputeClassConfig)
  {
    $this->defaultComputeClassConfig = $defaultComputeClassConfig;
  }
  
  public function getDefaultComputeClassConfig()
  {
    return $this->defaultComputeClassConfig;
  }
  
  public function setEnableNodeAutoprovisioning($enableNodeAutoprovisioning)
  {
    $this->enableNodeAutoprovisioning = $enableNodeAutoprovisioning;
  }
  
  public function getEnableNodeAutoprovisioning()
  {
    return $this->enableNodeAutoprovisioning;
  }
  
  public function setResourceLimits($resourceLimits)
  {
    $this->resourceLimits = $resourceLimits;
  }
  
  public function getResourceLimits()
  {
    return $this->resourceLimits;
  }
}


class_alias(ClusterAutoscaling::class, 'Google_Service_Container_ClusterAutoscaling');
