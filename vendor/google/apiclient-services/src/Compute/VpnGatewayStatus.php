<?php


namespace Google\Service\Compute;

class VpnGatewayStatus extends \Google\Collection
{
  protected $collection_key = 'vpnConnections';
  protected $vpnConnectionsType = VpnGatewayStatusVpnConnection::class;
  protected $vpnConnectionsDataType = 'array';

  
  public function setVpnConnections($vpnConnections)
  {
    $this->vpnConnections = $vpnConnections;
  }
  
  public function getVpnConnections()
  {
    return $this->vpnConnections;
  }
}


class_alias(VpnGatewayStatus::class, 'Google_Service_Compute_VpnGatewayStatus');
