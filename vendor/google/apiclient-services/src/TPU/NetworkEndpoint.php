<?php


namespace Google\Service\TPU;

class NetworkEndpoint extends \Google\Model
{
  protected $accessConfigType = AccessConfig::class;
  protected $accessConfigDataType = '';
  
  public $ipAddress;
  
  public $port;

  
  public function setAccessConfig(AccessConfig $accessConfig)
  {
    $this->accessConfig = $accessConfig;
  }
  
  public function getAccessConfig()
  {
    return $this->accessConfig;
  }
  
  public function setIpAddress($ipAddress)
  {
    $this->ipAddress = $ipAddress;
  }
  
  public function getIpAddress()
  {
    return $this->ipAddress;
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


class_alias(NetworkEndpoint::class, 'Google_Service_TPU_NetworkEndpoint');
