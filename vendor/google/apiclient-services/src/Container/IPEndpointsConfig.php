<?php


namespace Google\Service\Container;

class IPEndpointsConfig extends \Google\Model
{
  protected $authorizedNetworksConfigType = MasterAuthorizedNetworksConfig::class;
  protected $authorizedNetworksConfigDataType = '';
  
  public $enablePublicEndpoint;
  
  public $enabled;
  
  public $globalAccess;
  
  public $privateEndpoint;
  
  public $privateEndpointSubnetwork;
  
  public $publicEndpoint;

  
  public function setAuthorizedNetworksConfig(MasterAuthorizedNetworksConfig $authorizedNetworksConfig)
  {
    $this->authorizedNetworksConfig = $authorizedNetworksConfig;
  }
  
  public function getAuthorizedNetworksConfig()
  {
    return $this->authorizedNetworksConfig;
  }
  
  public function setEnablePublicEndpoint($enablePublicEndpoint)
  {
    $this->enablePublicEndpoint = $enablePublicEndpoint;
  }
  
  public function getEnablePublicEndpoint()
  {
    return $this->enablePublicEndpoint;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setGlobalAccess($globalAccess)
  {
    $this->globalAccess = $globalAccess;
  }
  
  public function getGlobalAccess()
  {
    return $this->globalAccess;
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


class_alias(IPEndpointsConfig::class, 'Google_Service_Container_IPEndpointsConfig');
