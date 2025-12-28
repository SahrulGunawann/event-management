<?php


namespace Google\Service\Compute;

class SubnetworkUtilizationDetailsIPV6Utilization extends \Google\Model
{
  protected $totalAllocatedIpType = Uint128::class;
  protected $totalAllocatedIpDataType = '';
  protected $totalFreeIpType = Uint128::class;
  protected $totalFreeIpDataType = '';

  
  public function setTotalAllocatedIp(Uint128 $totalAllocatedIp)
  {
    $this->totalAllocatedIp = $totalAllocatedIp;
  }
  
  public function getTotalAllocatedIp()
  {
    return $this->totalAllocatedIp;
  }
  
  public function setTotalFreeIp(Uint128 $totalFreeIp)
  {
    $this->totalFreeIp = $totalFreeIp;
  }
  
  public function getTotalFreeIp()
  {
    return $this->totalFreeIp;
  }
}


class_alias(SubnetworkUtilizationDetailsIPV6Utilization::class, 'Google_Service_Compute_SubnetworkUtilizationDetailsIPV6Utilization');
