<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1Peering extends \Google\Collection
{
  protected $collection_key = 'dnsZones';
  
  public $dnsZones;
  
  public $targetNetwork;

  
  public function setDnsZones($dnsZones)
  {
    $this->dnsZones = $dnsZones;
  }
  
  public function getDnsZones()
  {
    return $this->dnsZones;
  }
  
  public function setTargetNetwork($targetNetwork)
  {
    $this->targetNetwork = $targetNetwork;
  }
  
  public function getTargetNetwork()
  {
    return $this->targetNetwork;
  }
}


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1Peering::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1Peering');
