<?php


namespace Google\Service\GKEHub;

class ServiceMeshSpec extends \Google\Model
{
  
  public const CONFIG_API_CONFIG_API_UNSPECIFIED = 'CONFIG_API_UNSPECIFIED';
  
  public const CONFIG_API_CONFIG_API_ISTIO = 'CONFIG_API_ISTIO';
  
  public const CONFIG_API_CONFIG_API_GATEWAY = 'CONFIG_API_GATEWAY';
  
  public const CONTROL_PLANE_CONTROL_PLANE_MANAGEMENT_UNSPECIFIED = 'CONTROL_PLANE_MANAGEMENT_UNSPECIFIED';
  
  public const CONTROL_PLANE_AUTOMATIC = 'AUTOMATIC';
  
  public const CONTROL_PLANE_MANUAL = 'MANUAL';
  
  public const DEFAULT_CHANNEL_CHANNEL_UNSPECIFIED = 'CHANNEL_UNSPECIFIED';
  
  public const DEFAULT_CHANNEL_RAPID = 'RAPID';
  
  public const DEFAULT_CHANNEL_REGULAR = 'REGULAR';
  
  public const DEFAULT_CHANNEL_STABLE = 'STABLE';
  
  public const MANAGEMENT_MANAGEMENT_UNSPECIFIED = 'MANAGEMENT_UNSPECIFIED';
  
  public const MANAGEMENT_MANAGEMENT_AUTOMATIC = 'MANAGEMENT_AUTOMATIC';
  
  public const MANAGEMENT_MANAGEMENT_MANUAL = 'MANAGEMENT_MANUAL';
  
  public const MANAGEMENT_MANAGEMENT_NOT_INSTALLED = 'MANAGEMENT_NOT_INSTALLED';
  
  public $configApi;
  
  public $controlPlane;
  
  public $defaultChannel;
  
  public $management;

  
  public function setConfigApi($configApi)
  {
    $this->configApi = $configApi;
  }
  
  public function getConfigApi()
  {
    return $this->configApi;
  }
  
  public function setControlPlane($controlPlane)
  {
    $this->controlPlane = $controlPlane;
  }
  
  public function getControlPlane()
  {
    return $this->controlPlane;
  }
  
  public function setDefaultChannel($defaultChannel)
  {
    $this->defaultChannel = $defaultChannel;
  }
  
  public function getDefaultChannel()
  {
    return $this->defaultChannel;
  }
  
  public function setManagement($management)
  {
    $this->management = $management;
  }
  
  public function getManagement()
  {
    return $this->management;
  }
}


class_alias(ServiceMeshSpec::class, 'Google_Service_GKEHub_ServiceMeshSpec');
