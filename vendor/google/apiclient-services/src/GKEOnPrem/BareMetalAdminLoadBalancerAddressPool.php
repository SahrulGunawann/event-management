<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminLoadBalancerAddressPool extends \Google\Collection
{
  protected $collection_key = 'addresses';
  
  public $addresses;
  
  public $avoidBuggyIps;
  
  public $manualAssign;
  
  public $pool;

  
  public function setAddresses($addresses)
  {
    $this->addresses = $addresses;
  }
  
  public function getAddresses()
  {
    return $this->addresses;
  }
  
  public function setAvoidBuggyIps($avoidBuggyIps)
  {
    $this->avoidBuggyIps = $avoidBuggyIps;
  }
  
  public function getAvoidBuggyIps()
  {
    return $this->avoidBuggyIps;
  }
  
  public function setManualAssign($manualAssign)
  {
    $this->manualAssign = $manualAssign;
  }
  
  public function getManualAssign()
  {
    return $this->manualAssign;
  }
  
  public function setPool($pool)
  {
    $this->pool = $pool;
  }
  
  public function getPool()
  {
    return $this->pool;
  }
}


class_alias(BareMetalAdminLoadBalancerAddressPool::class, 'Google_Service_GKEOnPrem_BareMetalAdminLoadBalancerAddressPool');
