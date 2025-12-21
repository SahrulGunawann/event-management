<?php


namespace Google\Service\Compute;

class NetworkEndpointGroupAppEngine extends \Google\Model
{
  
  public $service;
  
  public $urlMask;
  
  public $version;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setUrlMask($urlMask)
  {
    $this->urlMask = $urlMask;
  }
  
  public function getUrlMask()
  {
    return $this->urlMask;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(NetworkEndpointGroupAppEngine::class, 'Google_Service_Compute_NetworkEndpointGroupAppEngine');
