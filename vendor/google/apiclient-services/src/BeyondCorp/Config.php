<?php


namespace Google\Service\BeyondCorp;

class Config extends \Google\Collection
{
  protected $collection_key = 'destinationRoutes';
  protected $destinationRoutesType = DestinationRoute::class;
  protected $destinationRoutesDataType = 'array';
  
  public $transportProtocol;

  
  public function setDestinationRoutes($destinationRoutes)
  {
    $this->destinationRoutes = $destinationRoutes;
  }
  
  public function getDestinationRoutes()
  {
    return $this->destinationRoutes;
  }
  
  public function setTransportProtocol($transportProtocol)
  {
    $this->transportProtocol = $transportProtocol;
  }
  
  public function getTransportProtocol()
  {
    return $this->transportProtocol;
  }
}


class_alias(Config::class, 'Google_Service_BeyondCorp_Config');
