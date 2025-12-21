<?php


namespace Google\Service\Compute;

class VpnGatewayStatusTunnel extends \Google\Model
{
  
  public $localGatewayInterface;
  
  public $peerGatewayInterface;
  
  public $tunnelUrl;

  
  public function setLocalGatewayInterface($localGatewayInterface)
  {
    $this->localGatewayInterface = $localGatewayInterface;
  }
  
  public function getLocalGatewayInterface()
  {
    return $this->localGatewayInterface;
  }
  
  public function setPeerGatewayInterface($peerGatewayInterface)
  {
    $this->peerGatewayInterface = $peerGatewayInterface;
  }
  
  public function getPeerGatewayInterface()
  {
    return $this->peerGatewayInterface;
  }
  
  public function setTunnelUrl($tunnelUrl)
  {
    $this->tunnelUrl = $tunnelUrl;
  }
  
  public function getTunnelUrl()
  {
    return $this->tunnelUrl;
  }
}


class_alias(VpnGatewayStatusTunnel::class, 'Google_Service_Compute_VpnGatewayStatusTunnel');
