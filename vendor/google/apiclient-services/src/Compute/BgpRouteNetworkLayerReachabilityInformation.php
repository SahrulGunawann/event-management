<?php


namespace Google\Service\Compute;

class BgpRouteNetworkLayerReachabilityInformation extends \Google\Model
{
  
  public $pathId;
  
  public $prefix;

  
  public function setPathId($pathId)
  {
    $this->pathId = $pathId;
  }
  
  public function getPathId()
  {
    return $this->pathId;
  }
  
  public function setPrefix($prefix)
  {
    $this->prefix = $prefix;
  }
  
  public function getPrefix()
  {
    return $this->prefix;
  }
}


class_alias(BgpRouteNetworkLayerReachabilityInformation::class, 'Google_Service_Compute_BgpRouteNetworkLayerReachabilityInformation');
