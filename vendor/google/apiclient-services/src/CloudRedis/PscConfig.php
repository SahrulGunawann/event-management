<?php


namespace Google\Service\CloudRedis;

class PscConfig extends \Google\Model
{
  
  public $network;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
}


class_alias(PscConfig::class, 'Google_Service_CloudRedis_PscConfig');
