<?php


namespace Google\Service\ServiceNetworking;

class GoogleCloudServicenetworkingV1betaConnection extends \Google\Collection
{
  protected $collection_key = 'reservedPeeringRanges';
  
  public $network;
  
  public $peering;
  
  public $reservedPeeringRanges;
  
  public $service;

  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPeering($peering)
  {
    $this->peering = $peering;
  }
  
  public function getPeering()
  {
    return $this->peering;
  }
  
  public function setReservedPeeringRanges($reservedPeeringRanges)
  {
    $this->reservedPeeringRanges = $reservedPeeringRanges;
  }
  
  public function getReservedPeeringRanges()
  {
    return $this->reservedPeeringRanges;
  }
  
  public function setService($service)
  {
    $this->service = $service;
  }
  
  public function getService()
  {
    return $this->service;
  }
}


class_alias(GoogleCloudServicenetworkingV1betaConnection::class, 'Google_Service_ServiceNetworking_GoogleCloudServicenetworkingV1betaConnection');
