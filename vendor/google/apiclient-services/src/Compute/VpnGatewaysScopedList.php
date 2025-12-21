<?php


namespace Google\Service\Compute;

class VpnGatewaysScopedList extends \Google\Collection
{
  protected $collection_key = 'vpnGateways';
  protected $vpnGatewaysType = VpnGateway::class;
  protected $vpnGatewaysDataType = 'array';
  protected $warningType = VpnGatewaysScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setVpnGateways($vpnGateways)
  {
    $this->vpnGateways = $vpnGateways;
  }
  
  public function getVpnGateways()
  {
    return $this->vpnGateways;
  }
  
  public function setWarning(VpnGatewaysScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(VpnGatewaysScopedList::class, 'Google_Service_Compute_VpnGatewaysScopedList');
