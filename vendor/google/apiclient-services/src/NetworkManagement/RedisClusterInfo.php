<?php


namespace Google\Service\NetworkManagement;

class RedisClusterInfo extends \Google\Model
{
  
  public $discoveryEndpointIpAddress;
  
  public $displayName;
  
  public $location;
  
  public $networkUri;
  
  public $secondaryEndpointIpAddress;
  
  public $uri;

  
  public function setDiscoveryEndpointIpAddress($discoveryEndpointIpAddress)
  {
    $this->discoveryEndpointIpAddress = $discoveryEndpointIpAddress;
  }
  
  public function getDiscoveryEndpointIpAddress()
  {
    return $this->discoveryEndpointIpAddress;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setSecondaryEndpointIpAddress($secondaryEndpointIpAddress)
  {
    $this->secondaryEndpointIpAddress = $secondaryEndpointIpAddress;
  }
  
  public function getSecondaryEndpointIpAddress()
  {
    return $this->secondaryEndpointIpAddress;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(RedisClusterInfo::class, 'Google_Service_NetworkManagement_RedisClusterInfo');
