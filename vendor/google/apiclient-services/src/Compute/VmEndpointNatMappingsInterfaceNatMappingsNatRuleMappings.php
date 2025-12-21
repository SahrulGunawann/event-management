<?php


namespace Google\Service\Compute;

class VmEndpointNatMappingsInterfaceNatMappingsNatRuleMappings extends \Google\Collection
{
  protected $collection_key = 'natIpPortRanges';
  
  public $drainNatIpPortRanges;
  
  public $natIpPortRanges;
  
  public $numTotalDrainNatPorts;
  
  public $numTotalNatPorts;
  
  public $ruleNumber;

  
  public function setDrainNatIpPortRanges($drainNatIpPortRanges)
  {
    $this->drainNatIpPortRanges = $drainNatIpPortRanges;
  }
  
  public function getDrainNatIpPortRanges()
  {
    return $this->drainNatIpPortRanges;
  }
  
  public function setNatIpPortRanges($natIpPortRanges)
  {
    $this->natIpPortRanges = $natIpPortRanges;
  }
  
  public function getNatIpPortRanges()
  {
    return $this->natIpPortRanges;
  }
  
  public function setNumTotalDrainNatPorts($numTotalDrainNatPorts)
  {
    $this->numTotalDrainNatPorts = $numTotalDrainNatPorts;
  }
  
  public function getNumTotalDrainNatPorts()
  {
    return $this->numTotalDrainNatPorts;
  }
  
  public function setNumTotalNatPorts($numTotalNatPorts)
  {
    $this->numTotalNatPorts = $numTotalNatPorts;
  }
  
  public function getNumTotalNatPorts()
  {
    return $this->numTotalNatPorts;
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


class_alias(VmEndpointNatMappingsInterfaceNatMappingsNatRuleMappings::class, 'Google_Service_Compute_VmEndpointNatMappingsInterfaceNatMappingsNatRuleMappings');
