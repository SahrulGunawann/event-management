<?php


namespace Google\Service\Compute;

class NetworkEndpointGroupCloudFunction extends \Google\Model
{
  
  public $function;
  
  public $urlMask;

  
  public function setFunction($function)
  {
    $this->function = $function;
  }
  
  public function getFunction()
  {
    return $this->function;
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


class_alias(NetworkEndpointGroupCloudFunction::class, 'Google_Service_Compute_NetworkEndpointGroupCloudFunction');
