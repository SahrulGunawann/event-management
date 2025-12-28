<?php


namespace Google\Service\NetworkServices;

class HttpRouteDestination extends \Google\Model
{
  protected $requestHeaderModifierType = HttpRouteHeaderModifier::class;
  protected $requestHeaderModifierDataType = '';
  protected $responseHeaderModifierType = HttpRouteHeaderModifier::class;
  protected $responseHeaderModifierDataType = '';
  
  public $serviceName;
  
  public $weight;

  
  public function setRequestHeaderModifier(HttpRouteHeaderModifier $requestHeaderModifier)
  {
    $this->requestHeaderModifier = $requestHeaderModifier;
  }
  
  public function getRequestHeaderModifier()
  {
    return $this->requestHeaderModifier;
  }
  
  public function setResponseHeaderModifier(HttpRouteHeaderModifier $responseHeaderModifier)
  {
    $this->responseHeaderModifier = $responseHeaderModifier;
  }
  
  public function getResponseHeaderModifier()
  {
    return $this->responseHeaderModifier;
  }
  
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


class_alias(HttpRouteDestination::class, 'Google_Service_NetworkServices_HttpRouteDestination');
