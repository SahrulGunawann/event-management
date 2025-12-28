<?php


namespace Google\Service\GKEOnPrem;

class BareMetalControlPlaneConfig extends \Google\Collection
{
  protected $collection_key = 'apiServerArgs';
  protected $apiServerArgsType = BareMetalApiServerArgument::class;
  protected $apiServerArgsDataType = 'array';
  protected $controlPlaneNodePoolConfigType = BareMetalControlPlaneNodePoolConfig::class;
  protected $controlPlaneNodePoolConfigDataType = '';

  
  public function setApiServerArgs($apiServerArgs)
  {
    $this->apiServerArgs = $apiServerArgs;
  }
  
  public function getApiServerArgs()
  {
    return $this->apiServerArgs;
  }
  
  public function setControlPlaneNodePoolConfig(BareMetalControlPlaneNodePoolConfig $controlPlaneNodePoolConfig)
  {
    $this->controlPlaneNodePoolConfig = $controlPlaneNodePoolConfig;
  }
  
  public function getControlPlaneNodePoolConfig()
  {
    return $this->controlPlaneNodePoolConfig;
  }
}


class_alias(BareMetalControlPlaneConfig::class, 'Google_Service_GKEOnPrem_BareMetalControlPlaneConfig');
