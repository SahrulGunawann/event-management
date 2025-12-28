<?php


namespace Google\Service\Compute;

class NetworkEndpointGroupCloudRun extends \Google\Model
{
  
  public $service;
  
  public $tag;
  
  public $urlMask;

  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
  
  public function setUrlMask($urlMask)
  {
    $this->urlMask = $urlMask;
  }
  
  public function getUrlMask()
  {
    return $this->urlMask;
  }
}


class_alias(NetworkEndpointGroupCloudRun::class, 'Google_Service_Compute_NetworkEndpointGroupCloudRun');
