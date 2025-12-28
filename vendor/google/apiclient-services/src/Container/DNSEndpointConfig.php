<?php


namespace Google\Service\Container;

class DNSEndpointConfig extends \Google\Model
{
  
  public $allowExternalTraffic;
  
  public $enableK8sCertsViaDns;
  
  public $enableK8sTokensViaDns;
  
  public $endpoint;

  
  public function setAllowExternalTraffic($allowExternalTraffic)
  {
    $this->allowExternalTraffic = $allowExternalTraffic;
  }
  
  public function getAllowExternalTraffic()
  {
    return $this->allowExternalTraffic;
  }
  
  public function setEnableK8sCertsViaDns($enableK8sCertsViaDns)
  {
    $this->enableK8sCertsViaDns = $enableK8sCertsViaDns;
  }
  
  public function getEnableK8sCertsViaDns()
  {
    return $this->enableK8sCertsViaDns;
  }
  
  public function setEnableK8sTokensViaDns($enableK8sTokensViaDns)
  {
    $this->enableK8sTokensViaDns = $enableK8sTokensViaDns;
  }
  
  public function getEnableK8sTokensViaDns()
  {
    return $this->enableK8sTokensViaDns;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
}


class_alias(DNSEndpointConfig::class, 'Google_Service_Container_DNSEndpointConfig');
