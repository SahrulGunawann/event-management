<?php


namespace Google\Service\NetworkManagement;

class RedisInstanceInfo extends \Google\Model
{
  
  public $displayName;
  
  public $networkUri;
  
  public $primaryEndpointIp;
  
  public $readEndpointIp;
  
  public $region;
  
  public $uri;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setNetworkUri($networkUri)
  {
    $this->networkUri = $networkUri;
  }
  
  public function getNetworkUri()
  {
    return $this->networkUri;
  }
  
  public function setPrimaryEndpointIp($primaryEndpointIp)
  {
    $this->primaryEndpointIp = $primaryEndpointIp;
  }
  
  public function getPrimaryEndpointIp()
  {
    return $this->primaryEndpointIp;
  }
  
  public function setReadEndpointIp($readEndpointIp)
  {
    $this->readEndpointIp = $readEndpointIp;
  }
  
  public function getReadEndpointIp()
  {
    return $this->readEndpointIp;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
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


class_alias(RedisInstanceInfo::class, 'Google_Service_NetworkManagement_RedisInstanceInfo');
