<?php


namespace Google\Service\Backupdr;

class NetworkConfig extends \Google\Model
{
  
  public const PEERING_MODE_PEERING_MODE_UNSPECIFIED = 'PEERING_MODE_UNSPECIFIED';
  
  public const PEERING_MODE_PRIVATE_SERVICE_ACCESS = 'PRIVATE_SERVICE_ACCESS';
  
  public $network;
  
  public $peeringMode;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPeeringMode($peeringMode)
  {
    $this->peeringMode = $peeringMode;
  }
  
  public function getPeeringMode()
  {
    return $this->peeringMode;
  }
}


class_alias(NetworkConfig::class, 'Google_Service_Backupdr_NetworkConfig');
