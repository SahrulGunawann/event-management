<?php


namespace Google\Service\Compute;

class RouterStatusNatStatusNatRuleStatus extends \Google\Collection
{
  protected $collection_key = 'drainNatIps';
  
  public $activeNatIps;
  
  public $drainNatIps;
  
  public $minExtraIpsNeeded;
  
  public $numVmEndpointsWithNatMappings;
  
  public $ruleNumber;

  
  public function setActiveNatIps($activeNatIps)
  {
    $this->activeNatIps = $activeNatIps;
  }
  
  public function getActiveNatIps()
  {
    return $this->activeNatIps;
  }
  
  public function setDrainNatIps($drainNatIps)
  {
    $this->drainNatIps = $drainNatIps;
  }
  
  public function getDrainNatIps()
  {
    return $this->drainNatIps;
  }
  
  public function setMinExtraIpsNeeded($minExtraIpsNeeded)
  {
    $this->minExtraIpsNeeded = $minExtraIpsNeeded;
  }
  
  public function getMinExtraIpsNeeded()
  {
    return $this->minExtraIpsNeeded;
  }
  
  public function setNumVmEndpointsWithNatMappings($numVmEndpointsWithNatMappings)
  {
    $this->numVmEndpointsWithNatMappings = $numVmEndpointsWithNatMappings;
  }
  
  public function getNumVmEndpointsWithNatMappings()
  {
    return $this->numVmEndpointsWithNatMappings;
  }
  
  public function setRuleNumber($ruleNumber)
  {
    $this->ruleNumber = $ruleNumber;
  }
  
  public function getRuleNumber()
  {
    return $this->ruleNumber;
  }
}


class_alias(RouterStatusNatStatusNatRuleStatus::class, 'Google_Service_Compute_RouterStatusNatStatusNatRuleStatus');
