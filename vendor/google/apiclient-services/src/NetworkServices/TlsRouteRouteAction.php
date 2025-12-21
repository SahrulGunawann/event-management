<?php


namespace Google\Service\NetworkServices;

class TlsRouteRouteAction extends \Google\Collection
{
  protected $collection_key = 'destinations';
  protected $destinationsType = TlsRouteRouteDestination::class;
  protected $destinationsDataType = 'array';
  
  public $idleTimeout;

  
  public function setDestinations($destinations)
  {
    $this->destinations = $destinations;
  }
  
  public function getDestinations()
  {
    return $this->destinations;
  }
  
  public function setIdleTimeout($idleTimeout)
  {
    $this->idleTimeout = $idleTimeout;
  }
  
  public function getIdleTimeout()
  {
    return $this->idleTimeout;
  }
}


class_alias(TlsRouteRouteAction::class, 'Google_Service_NetworkServices_TlsRouteRouteAction');
