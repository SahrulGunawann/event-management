<?php


namespace Google\Service\Monitoring;

class TcpCheck extends \Google\Model
{
  protected $pingConfigType = PingConfig::class;
  protected $pingConfigDataType = '';
  
  public $port;

  
  public function setPingConfig(PingConfig $pingConfig)
  {
    $this->pingConfig = $pingConfig;
  }
  
  public function getPingConfig()
  {
    return $this->pingConfig;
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


class_alias(TcpCheck::class, 'Google_Service_Monitoring_TcpCheck');
