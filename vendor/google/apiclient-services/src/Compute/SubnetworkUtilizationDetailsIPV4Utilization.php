<?php


namespace Google\Service\Compute;

class SubnetworkUtilizationDetailsIPV4Utilization extends \Google\Model
{
  
  public $rangeName;
  
  public $totalAllocatedIp;
  
  public $totalFreeIp;

  
  public function setRangeName($rangeName)
  {
    $this->rangeName = $rangeName;
  }
  
  public function getRangeName()
  {
    return $this->rangeName;
  }
  
  public function setTotalAllocatedIp($totalAllocatedIp)
  {
    $this->totalAllocatedIp = $totalAllocatedIp;
  }
  
  public function getTotalAllocatedIp()
  {
    return $this->totalAllocatedIp;
  }
  
  public function setTotalFreeIp($totalFreeIp)
  {
    $this->totalFreeIp = $totalFreeIp;
  }
  
  public function getTotalFreeIp()
  {
    return $this->totalFreeIp;
  }
}


class_alias(SubnetworkUtilizationDetailsIPV4Utilization::class, 'Google_Service_Compute_SubnetworkUtilizationDetailsIPV4Utilization');
