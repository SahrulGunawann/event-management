<?php


namespace Google\Service\CloudDeploy;

class GatewayServiceMesh extends \Google\Model
{
  
  public $deployment;
  
  public $httpRoute;
  
  public $podSelectorLabel;
  protected $routeDestinationsType = RouteDestinations::class;
  protected $routeDestinationsDataType = '';
  
  public $routeUpdateWaitTime;
  
  public $service;
  
  public $stableCutbackDuration;

  
  public function setDeployment($deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setHttpRoute($httpRoute)
  {
    $this->httpRoute = $httpRoute;
  }
  
  public function getHttpRoute()
  {
    return $this->httpRoute;
  }
  
  public function setPodSelectorLabel($podSelectorLabel)
  {
    $this->podSelectorLabel = $podSelectorLabel;
  }
  
  public function getPodSelectorLabel()
  {
    return $this->podSelectorLabel;
  }
  
  public function setRouteDestinations(RouteDestinations $routeDestinations)
  {
    $this->routeDestinations = $routeDestinations;
  }
  
  public function getRouteDestinations()
  {
    return $this->routeDestinations;
  }
  
  public function setRouteUpdateWaitTime($routeUpdateWaitTime)
  {
    $this->routeUpdateWaitTime = $routeUpdateWaitTime;
  }
  
  public function getRouteUpdateWaitTime()
  {
    return $this->routeUpdateWaitTime;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
  
  public function setStableCutbackDuration($stableCutbackDuration)
  {
    $this->stableCutbackDuration = $stableCutbackDuration;
  }
  
  public function getStableCutbackDuration()
  {
    return $this->stableCutbackDuration;
  }
}


class_alias(GatewayServiceMesh::class, 'Google_Service_CloudDeploy_GatewayServiceMesh');
