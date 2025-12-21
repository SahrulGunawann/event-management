<?php


namespace Google\Service\ManagedKafka;

class NetworkConfig extends \Google\Model
{
  
  public $subnet;

  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_ManagedKafka_NetworkConfig');
