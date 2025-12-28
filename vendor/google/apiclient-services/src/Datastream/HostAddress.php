<?php


namespace Google\Service\Datastream;

class HostAddress extends \Google\Model
{
  
  public $hostname;
  
  public $port;

  
  public function setHostname($hostname)
  {
    $this->hostname = $hostname;
  }
  
  public function getHostname()
  {
    return $this->hostname;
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


class_alias(HostAddress::class, 'Google_Service_Datastream_HostAddress');
