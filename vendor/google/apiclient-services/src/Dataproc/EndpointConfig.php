<?php


namespace Google\Service\Dataproc;

class EndpointConfig extends \Google\Model
{
  
  public $enableHttpPortAccess;
  
  public $httpPorts;

  
  public function setEnableHttpPortAccess($enableHttpPortAccess)
  {
    $this->enableHttpPortAccess = $enableHttpPortAccess;
  }
  
  public function getEnableHttpPortAccess()
  {
    return $this->enableHttpPortAccess;
  }
  
  public function setHttpPorts($httpPorts)
  {
    $this->httpPorts = $httpPorts;
  }
  
  public function getHttpPorts()
  {
    return $this->httpPorts;
  }
}


class_alias(EndpointConfig::class, 'Google_Service_Dataproc_EndpointConfig');
