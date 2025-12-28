<?php


namespace Google\Service\CloudRedis;

class DiscoveryEndpoint extends \Google\Model
{
  
  public $address;
  
  public $port;
  protected $pscConfigType = PscConfig::class;
  protected $pscConfigDataType = '';

  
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
  
  public function setPscConfig(PscConfig $pscConfig)
  {
    $this->pscConfig = $pscConfig;
  }
  
  public function getPscConfig()
  {
    return $this->pscConfig;
  }
}


class_alias(DiscoveryEndpoint::class, 'Google_Service_CloudRedis_DiscoveryEndpoint');
