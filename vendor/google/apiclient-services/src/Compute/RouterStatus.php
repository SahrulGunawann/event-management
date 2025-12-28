<?php


namespace Google\Service\Compute;

class RouterStatus extends \Google\Collection
{
  protected $collection_key = 'natStatus';
  protected $bestRoutesType = Route::class;
  protected $bestRoutesDataType = 'array';
  protected $bestRoutesForRouterType = Route::class;
  protected $bestRoutesForRouterDataType = 'array';
  protected $bgpPeerStatusType = RouterStatusBgpPeerStatus::class;
  protected $bgpPeerStatusDataType = 'array';
  protected $natStatusType = RouterStatusNatStatus::class;
  protected $natStatusDataType = 'array';
  
  public $network;

  
  public function setBestRoutes($bestRoutes)
  {
    $this->bestRoutes = $bestRoutes;
  }
  
  public function getBestRoutes()
  {
    return $this->bestRoutes;
  }
  
  public function setBestRoutesForRouter($bestRoutesForRouter)
  {
    $this->bestRoutesForRouter = $bestRoutesForRouter;
  }
  
  public function getBestRoutesForRouter()
  {
    return $this->bestRoutesForRouter;
  }
  
  public function setBgpPeerStatus($bgpPeerStatus)
  {
    $this->bgpPeerStatus = $bgpPeerStatus;
  }
  
  public function getBgpPeerStatus()
  {
    return $this->bgpPeerStatus;
  }
  
  public function setNatStatus($natStatus)
  {
    $this->natStatus = $natStatus;
  }
  
  public function getNatStatus()
  {
    return $this->natStatus;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
}


class_alias(RouterStatus::class, 'Google_Service_Compute_RouterStatus');
