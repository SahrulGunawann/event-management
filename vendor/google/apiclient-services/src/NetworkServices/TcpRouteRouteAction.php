<?php


namespace Google\Service\NetworkServices;

class TcpRouteRouteAction extends \Google\Collection
{
  protected $collection_key = 'destinations';
  protected $destinationsType = TcpRouteRouteDestination::class;
  protected $destinationsDataType = 'array';
  
  public $idleTimeout;
  
  public $originalDestination;

  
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
  
  public function setOriginalDestination($originalDestination)
  {
    $this->originalDestination = $originalDestination;
  }
  
  public function getOriginalDestination()
  {
    return $this->originalDestination;
  }
}


class_alias(TcpRouteRouteAction::class, 'Google_Service_NetworkServices_TcpRouteRouteAction');
