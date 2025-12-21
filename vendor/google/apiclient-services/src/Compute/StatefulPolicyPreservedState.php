<?php


namespace Google\Service\Compute;

class StatefulPolicyPreservedState extends \Google\Model
{
  protected $disksType = StatefulPolicyPreservedStateDiskDevice::class;
  protected $disksDataType = 'map';
  protected $externalIPsType = StatefulPolicyPreservedStateNetworkIp::class;
  protected $externalIPsDataType = 'map';
  protected $internalIPsType = StatefulPolicyPreservedStateNetworkIp::class;
  protected $internalIPsDataType = 'map';

  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setExternalIPs($externalIPs)
  {
    $this->externalIPs = $externalIPs;
  }
  
  public function getExternalIPs()
  {
    return $this->externalIPs;
  }
  
  public function setInternalIPs($internalIPs)
  {
    $this->internalIPs = $internalIPs;
  }
  
  public function getInternalIPs()
  {
    return $this->internalIPs;
  }
}


class_alias(StatefulPolicyPreservedState::class, 'Google_Service_Compute_StatefulPolicyPreservedState');
