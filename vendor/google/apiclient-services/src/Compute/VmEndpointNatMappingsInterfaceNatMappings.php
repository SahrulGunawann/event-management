<?php


namespace Google\Service\Compute;

class VmEndpointNatMappingsInterfaceNatMappings extends \Google\Collection
{
  protected $collection_key = 'ruleMappings';
  
  public $drainNatIpPortRanges;
  
  public $natIpPortRanges;
  
  public $numTotalDrainNatPorts;
  
  public $numTotalNatPorts;
  protected $ruleMappingsType = VmEndpointNatMappingsInterfaceNatMappingsNatRuleMappings::class;
  protected $ruleMappingsDataType = 'array';
  
  public $sourceAliasIpRange;
  
  public $sourceVirtualIp;

  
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
  
  public function setRuleMappings($ruleMappings)
  {
    $this->ruleMappings = $ruleMappings;
  }
  
  public function getRuleMappings()
  {
    return $this->ruleMappings;
  }
  
  public function setSourceAliasIpRange($sourceAliasIpRange)
  {
    $this->sourceAliasIpRange = $sourceAliasIpRange;
  }
  
  public function getSourceAliasIpRange()
  {
    return $this->sourceAliasIpRange;
  }
  
  public function setSourceVirtualIp($sourceVirtualIp)
  {
    $this->sourceVirtualIp = $sourceVirtualIp;
  }
  
  public function getSourceVirtualIp()
  {
    return $this->sourceVirtualIp;
  }
}


class_alias(VmEndpointNatMappingsInterfaceNatMappings::class, 'Google_Service_Compute_VmEndpointNatMappingsInterfaceNatMappings');
