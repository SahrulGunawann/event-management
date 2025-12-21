<?php


namespace Google\Service\Container;

class PrivateClusterConfig extends \Google\Model
{
  
  public $enablePrivateEndpoint;
  
  public $enablePrivateNodes;
  protected $masterGlobalAccessConfigType = PrivateClusterMasterGlobalAccessConfig::class;
  protected $masterGlobalAccessConfigDataType = '';
  
  public $masterIpv4CidrBlock;
  
  public $peeringName;
  
  public $privateEndpoint;
  
  public $privateEndpointSubnetwork;
  
  public $publicEndpoint;

  
  public function setEnablePrivateEndpoint($enablePrivateEndpoint)
  {
    $this->enablePrivateEndpoint = $enablePrivateEndpoint;
  }
  
  public function getEnablePrivateEndpoint()
  {
    return $this->enablePrivateEndpoint;
  }
  
  public function setEnablePrivateNodes($enablePrivateNodes)
  {
    $this->enablePrivateNodes = $enablePrivateNodes;
  }
  
  public function getEnablePrivateNodes()
  {
    return $this->enablePrivateNodes;
  }
  
  public function setMasterGlobalAccessConfig(PrivateClusterMasterGlobalAccessConfig $masterGlobalAccessConfig)
  {
    $this->masterGlobalAccessConfig = $masterGlobalAccessConfig;
  }
  
  public function getMasterGlobalAccessConfig()
  {
    return $this->masterGlobalAccessConfig;
  }
  
  public function setMasterIpv4CidrBlock($masterIpv4CidrBlock)
  {
    $this->masterIpv4CidrBlock = $masterIpv4CidrBlock;
  }
  
  public function getMasterIpv4CidrBlock()
  {
    return $this->masterIpv4CidrBlock;
  }
  
  public function setPeeringName($peeringName)
  {
    $this->peeringName = $peeringName;
  }
  
  public function getPeeringName()
  {
    return $this->peeringName;
  }
  
  public function setPrivateEndpoint($privateEndpoint)
  {
    $this->privateEndpoint = $privateEndpoint;
  }
  
  public function getPrivateEndpoint()
  {
    return $this->privateEndpoint;
  }
  
  public function setPrivateEndpointSubnetwork($privateEndpointSubnetwork)
  {
    $this->privateEndpointSubnetwork = $privateEndpointSubnetwork;
  }
  
  public function getPrivateEndpointSubnetwork()
  {
    return $this->privateEndpointSubnetwork;
  }
  
  public function setPublicEndpoint($publicEndpoint)
  {
    $this->publicEndpoint = $publicEndpoint;
  }
  
  public function getPublicEndpoint()
  {
    return $this->publicEndpoint;
  }
}


class_alias(PrivateClusterConfig::class, 'Google_Service_Container_PrivateClusterConfig');
