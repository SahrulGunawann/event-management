<?php


namespace Google\Service\Compute;

class BgpRoute extends \Google\Collection
{
  public const ORIGIN_BGP_ORIGIN_EGP = 'BGP_ORIGIN_EGP';
  public const ORIGIN_BGP_ORIGIN_IGP = 'BGP_ORIGIN_IGP';
  public const ORIGIN_BGP_ORIGIN_INCOMPLETE = 'BGP_ORIGIN_INCOMPLETE';
  protected $collection_key = 'communities';
  protected $asPathsType = BgpRouteAsPath::class;
  protected $asPathsDataType = 'array';
  
  public $communities;
  protected $destinationType = BgpRouteNetworkLayerReachabilityInformation::class;
  protected $destinationDataType = '';
  
  public $med;
  
  public $origin;

  
  public function setAsPaths($asPaths)
  {
    $this->asPaths = $asPaths;
  }
  
  public function getAsPaths()
  {
    return $this->asPaths;
  }
  
  public function setCommunities($communities)
  {
    $this->communities = $communities;
  }
  
  public function getCommunities()
  {
    return $this->communities;
  }
  
  public function setDestination(BgpRouteNetworkLayerReachabilityInformation $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setMed($med)
  {
    $this->med = $med;
  }
  
  public function getMed()
  {
    return $this->med;
  }
  
  public function setOrigin($origin)
  {
    $this->origin = $origin;
  }
  
  public function getOrigin()
  {
    return $this->origin;
  }
}


class_alias(BgpRoute::class, 'Google_Service_Compute_BgpRoute');
