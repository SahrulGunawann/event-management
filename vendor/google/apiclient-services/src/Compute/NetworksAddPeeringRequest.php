<?php


namespace Google\Service\Compute;

class NetworksAddPeeringRequest extends \Google\Model
{
  
  public $autoCreateRoutes;
  
  public $name;
  protected $networkPeeringType = NetworkPeering::class;
  protected $networkPeeringDataType = '';
  
  public $peerNetwork;

  
  public function setAutoCreateRoutes($autoCreateRoutes)
  {
    $this->autoCreateRoutes = $autoCreateRoutes;
  }
  
  public function getAutoCreateRoutes()
  {
    return $this->autoCreateRoutes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkPeering(NetworkPeering $networkPeering)
  {
    $this->networkPeering = $networkPeering;
  }
  
  public function getNetworkPeering()
  {
    return $this->networkPeering;
  }
  
  public function setPeerNetwork($peerNetwork)
  {
    $this->peerNetwork = $peerNetwork;
  }
  
  public function getPeerNetwork()
  {
    return $this->peerNetwork;
  }
}


class_alias(NetworksAddPeeringRequest::class, 'Google_Service_Compute_NetworksAddPeeringRequest');
