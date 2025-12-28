<?php


namespace Google\Service\NetworkServices;

class GatewayRouteView extends \Google\Model
{
  
  public $name;
  
  public $routeId;
  
  public $routeLocation;
  
  public $routeProjectNumber;
  
  public $routeType;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRouteId($routeId)
  {
    $this->routeId = $routeId;
  }
  
  public function getRouteId()
  {
    return $this->routeId;
  }
  
  public function setRouteLocation($routeLocation)
  {
    $this->routeLocation = $routeLocation;
  }
  
  public function getRouteLocation()
  {
    return $this->routeLocation;
  }
  
  public function setRouteProjectNumber($routeProjectNumber)
  {
    $this->routeProjectNumber = $routeProjectNumber;
  }
  
  public function getRouteProjectNumber()
  {
    return $this->routeProjectNumber;
  }
  
  public function setRouteType($routeType)
  {
    $this->routeType = $routeType;
  }
  
  public function getRouteType()
  {
    return $this->routeType;
  }
}


class_alias(GatewayRouteView::class, 'Google_Service_NetworkServices_GatewayRouteView');
