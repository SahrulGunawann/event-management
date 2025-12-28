<?php


namespace Google\Service\Compute;

class VpnTunnelsScopedList extends \Google\Collection
{
  protected $collection_key = 'vpnTunnels';
  protected $vpnTunnelsType = VpnTunnel::class;
  protected $vpnTunnelsDataType = 'array';
  protected $warningType = VpnTunnelsScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setVpnTunnels($vpnTunnels)
  {
    $this->vpnTunnels = $vpnTunnels;
  }
  
  public function getVpnTunnels()
  {
    return $this->vpnTunnels;
  }
  
  public function setWarning(VpnTunnelsScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(VpnTunnelsScopedList::class, 'Google_Service_Compute_VpnTunnelsScopedList');
