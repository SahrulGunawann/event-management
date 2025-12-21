<?php


namespace Google\Service\NetworkServices;

class TcpRouteRouteMatch extends \Google\Model
{
  
  public $address;
  
  public $port;

  
  public function setAddress($address)
  {
    $this->address = $address;
  }
  
  public function getAddress()
  {
    return $this->address;
  }
  
  public function setPort($port)
  {
    $this->port = $port;
  }
  
  public function getPort()
  {
    return $this->port;
  }
}


class_alias(TcpRouteRouteMatch::class, 'Google_Service_NetworkServices_TcpRouteRouteMatch');
