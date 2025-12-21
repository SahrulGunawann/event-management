<?php


namespace Google\Service\NetworkServices;

class TlsRouteRouteDestination extends \Google\Model
{
  
  public $serviceName;
  
  public $weight;

  
  public function setServiceName($serviceName)
  {
    $this->serviceName = $serviceName;
  }
  
  public function getServiceName()
  {
    return $this->serviceName;
  }
  
  public function setWeight($weight)
  {
    $this->weight = $weight;
  }
  
  public function getWeight()
  {
    return $this->weight;
  }
}


class_alias(TlsRouteRouteDestination::class, 'Google_Service_NetworkServices_TlsRouteRouteDestination');
