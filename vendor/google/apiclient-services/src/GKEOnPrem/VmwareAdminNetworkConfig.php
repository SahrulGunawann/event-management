<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminNetworkConfig extends \Google\Collection
{
  protected $collection_key = 'serviceAddressCidrBlocks';
  protected $dhcpIpConfigType = VmwareDhcpIpConfig::class;
  protected $dhcpIpConfigDataType = '';
  protected $haControlPlaneConfigType = VmwareAdminHAControlPlaneConfig::class;
  protected $haControlPlaneConfigDataType = '';
  protected $hostConfigType = VmwareHostConfig::class;
  protected $hostConfigDataType = '';
  
  public $podAddressCidrBlocks;
  
  public $serviceAddressCidrBlocks;
  protected $staticIpConfigType = VmwareStaticIpConfig::class;
  protected $staticIpConfigDataType = '';
  
  public $vcenterNetwork;

  
  public function setDhcpIpConfig(VmwareDhcpIpConfig $dhcpIpConfig)
  {
    $this->dhcpIpConfig = $dhcpIpConfig;
  }
  
  public function getDhcpIpConfig()
  {
    return $this->dhcpIpConfig;
  }
  
  public function setHaControlPlaneConfig(VmwareAdminHAControlPlaneConfig $haControlPlaneConfig)
  {
    $this->haControlPlaneConfig = $haControlPlaneConfig;
  }
  
  public function getHaControlPlaneConfig()
  {
    return $this->haControlPlaneConfig;
  }
  
  public function setHostConfig(VmwareHostConfig $hostConfig)
  {
    $this->hostConfig = $hostConfig;
  }
  
  public function getHostConfig()
  {
    return $this->hostConfig;
  }
  
  public function setPodAddressCidrBlocks($podAddressCidrBlocks)
  {
    $this->podAddressCidrBlocks = $podAddressCidrBlocks;
  }
  
  public function getPodAddressCidrBlocks()
  {
    return $this->podAddressCidrBlocks;
  }
  
  public function setServiceAddressCidrBlocks($serviceAddressCidrBlocks)
  {
    $this->serviceAddressCidrBlocks = $serviceAddressCidrBlocks;
  }
  
  public function getServiceAddressCidrBlocks()
  {
    return $this->serviceAddressCidrBlocks;
  }
  
  public function setStaticIpConfig(VmwareStaticIpConfig $staticIpConfig)
  {
    $this->staticIpConfig = $staticIpConfig;
  }
  
  public function getStaticIpConfig()
  {
    return $this->staticIpConfig;
  }
  
  public function setVcenterNetwork($vcenterNetwork)
  {
    $this->vcenterNetwork = $vcenterNetwork;
  }
  
  public function getVcenterNetwork()
  {
    return $this->vcenterNetwork;
  }
}


class_alias(VmwareAdminNetworkConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminNetworkConfig');
