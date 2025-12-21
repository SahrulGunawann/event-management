<?php


namespace Google\Service\GKEOnPrem;

class VmwareNetworkConfig extends \Google\Collection
{
  protected $collection_key = 'serviceAddressCidrBlocks';
  protected $controlPlaneV2ConfigType = VmwareControlPlaneV2Config::class;
  protected $controlPlaneV2ConfigDataType = '';
  protected $dhcpIpConfigType = VmwareDhcpIpConfig::class;
  protected $dhcpIpConfigDataType = '';
  protected $hostConfigType = VmwareHostConfig::class;
  protected $hostConfigDataType = '';
  
  public $podAddressCidrBlocks;
  
  public $serviceAddressCidrBlocks;
  protected $staticIpConfigType = VmwareStaticIpConfig::class;
  protected $staticIpConfigDataType = '';
  
  public $vcenterNetwork;

  
  public function setControlPlaneV2Config(VmwareControlPlaneV2Config $controlPlaneV2Config)
  {
    $this->controlPlaneV2Config = $controlPlaneV2Config;
  }
  
  public function getControlPlaneV2Config()
  {
    return $this->controlPlaneV2Config;
  }
  
  public function setDhcpIpConfig(VmwareDhcpIpConfig $dhcpIpConfig)
  {
    $this->dhcpIpConfig = $dhcpIpConfig;
  }
  
  public function getDhcpIpConfig()
  {
    return $this->dhcpIpConfig;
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


class_alias(VmwareNetworkConfig::class, 'Google_Service_GKEOnPrem_VmwareNetworkConfig');
