<?php


namespace Google\Service\Compute;

class TargetVpnGatewaysScopedList extends \Google\Collection
{
  protected $collection_key = 'targetVpnGateways';
  protected $targetVpnGatewaysType = TargetVpnGateway::class;
  protected $targetVpnGatewaysDataType = 'array';
  protected $warningType = TargetVpnGatewaysScopedListWarning::class;
  protected $warningDataType = '';

  
  public function setTargetVpnGateways($targetVpnGateways)
  {
    $this->targetVpnGateways = $targetVpnGateways;
  }
  
  public function getTargetVpnGateways()
  {
    return $this->targetVpnGateways;
  }
  
  public function setWarning(TargetVpnGatewaysScopedListWarning $warning)
  {
    $this->warning = $warning;
  }
  
  public function getWarning()
  {
    return $this->warning;
  }
}


class_alias(TargetVpnGatewaysScopedList::class, 'Google_Service_Compute_TargetVpnGatewaysScopedList');
