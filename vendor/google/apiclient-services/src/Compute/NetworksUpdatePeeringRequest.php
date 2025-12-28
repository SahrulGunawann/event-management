<?php


namespace Google\Service\Compute;

class NetworksUpdatePeeringRequest extends \Google\Model
{
  protected $networkPeeringType = NetworkPeering::class;
  protected $networkPeeringDataType = '';

  
  public function setNetworkPeering(NetworkPeering $networkPeering)
  {
    $this->networkPeering = $networkPeering;
  }
  
  public function getNetworkPeering()
  {
    return $this->networkPeering;
  }
}


class_alias(NetworksUpdatePeeringRequest::class, 'Google_Service_Compute_NetworksUpdatePeeringRequest');
