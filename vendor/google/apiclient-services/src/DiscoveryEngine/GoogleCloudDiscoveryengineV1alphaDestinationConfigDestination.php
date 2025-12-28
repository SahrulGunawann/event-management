<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaDestinationConfigDestination extends \Google\Model
{
  
  public $host;
  
  public $port;

  
  public function setHost($host)
  {
    $this->host = $host;
  }
  
  public function getHost()
  {
    return $this->host;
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


class_alias(GoogleCloudDiscoveryengineV1alphaDestinationConfigDestination::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaDestinationConfigDestination');
