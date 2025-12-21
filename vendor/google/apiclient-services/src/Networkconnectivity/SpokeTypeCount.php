<?php


namespace Google\Service\Networkconnectivity;

class SpokeTypeCount extends \Google\Model
{
  
  public const SPOKE_TYPE_SPOKE_TYPE_UNSPECIFIED = 'SPOKE_TYPE_UNSPECIFIED';
  
  public const SPOKE_TYPE_VPN_TUNNEL = 'VPN_TUNNEL';
  
  public const SPOKE_TYPE_INTERCONNECT_ATTACHMENT = 'INTERCONNECT_ATTACHMENT';
  
  public const SPOKE_TYPE_ROUTER_APPLIANCE = 'ROUTER_APPLIANCE';
  
  public const SPOKE_TYPE_VPC_NETWORK = 'VPC_NETWORK';
  
  public const SPOKE_TYPE_PRODUCER_VPC_NETWORK = 'PRODUCER_VPC_NETWORK';
  
  public $count;
  
  public $spokeType;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setSpokeType($spokeType)
  {
    $this->spokeType = $spokeType;
  }
  
  public function getSpokeType()
  {
    return $this->spokeType;
  }
}


class_alias(SpokeTypeCount::class, 'Google_Service_Networkconnectivity_SpokeTypeCount');
