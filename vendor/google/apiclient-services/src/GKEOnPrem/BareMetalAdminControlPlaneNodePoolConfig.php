<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminControlPlaneNodePoolConfig extends \Google\Model
{
  protected $nodePoolConfigType = BareMetalNodePoolConfig::class;
  protected $nodePoolConfigDataType = '';

  
  public function setNodePoolConfig(BareMetalNodePoolConfig $nodePoolConfig)
  {
    $this->nodePoolConfig = $nodePoolConfig;
  }
  
  public function getNodePoolConfig()
  {
    return $this->nodePoolConfig;
  }
}


class_alias(BareMetalAdminControlPlaneNodePoolConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminControlPlaneNodePoolConfig');
