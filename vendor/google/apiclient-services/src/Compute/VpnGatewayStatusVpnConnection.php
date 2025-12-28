<?php


namespace Google\Service\Compute;

class VpnGatewayStatusVpnConnection extends \Google\Collection
{
  protected $collection_key = 'tunnels';
  
  public $peerExternalGateway;
  
  public $peerGcpGateway;
  protected $stateType = VpnGatewayStatusHighAvailabilityRequirementState::class;
  protected $stateDataType = '';
  protected $tunnelsType = VpnGatewayStatusTunnel::class;
  protected $tunnelsDataType = 'array';

  
  public function setPeerExternalGateway($peerExternalGateway)
  {
    $this->peerExternalGateway = $peerExternalGateway;
  }
  
  public function getPeerExternalGateway()
  {
    return $this->peerExternalGateway;
  }
  
  public function setPeerGcpGateway($peerGcpGateway)
  {
    $this->peerGcpGateway = $peerGcpGateway;
  }
  
  public function getPeerGcpGateway()
  {
    return $this->peerGcpGateway;
  }
  
  public function setState(VpnGatewayStatusHighAvailabilityRequirementState $state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTunnels($tunnels)
  {
    $this->tunnels = $tunnels;
  }
  
  public function getTunnels()
  {
    return $this->tunnels;
  }
}


class_alias(VpnGatewayStatusVpnConnection::class, 'Google_Service_Compute_VpnGatewayStatusVpnConnection');
