<?php


namespace Google\Service\NetworkSecurity;

class Destination extends \Google\Collection
{
  protected $collection_key = 'ports';
  
  public $hosts;
  protected $httpHeaderMatchType = HttpHeaderMatch::class;
  protected $httpHeaderMatchDataType = '';
  
  public $methods;
  
  public $ports;

  
  public function setHosts($hosts)
  {
    $this->hosts = $hosts;
  }
  
  public function getHosts()
  {
    return $this->hosts;
  }
  
  public function setHttpHeaderMatch(HttpHeaderMatch $httpHeaderMatch)
  {
    $this->httpHeaderMatch = $httpHeaderMatch;
  }
  
  public function getHttpHeaderMatch()
  {
    return $this->httpHeaderMatch;
  }
  
  public function setMethods($methods)
  {
    $this->methods = $methods;
  }
  
  public function getMethods()
  {
    return $this->methods;
  }
  
  public function setPorts($ports)
  {
    $this->ports = $ports;
  }
  
  public function getPorts()
  {
    return $this->ports;
  }
}


class_alias(Destination::class, 'Google_Service_NetworkSecurity_Destination');
