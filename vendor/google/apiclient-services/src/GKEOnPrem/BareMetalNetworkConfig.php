<?php


namespace Google\Service\GKEOnPrem;

class BareMetalNetworkConfig extends \Google\Model
{
  
  public $advancedNetworking;
  protected $islandModeCidrType = BareMetalIslandModeCidrConfig::class;
  protected $islandModeCidrDataType = '';
  protected $multipleNetworkInterfacesConfigType = BareMetalMultipleNetworkInterfacesConfig::class;
  protected $multipleNetworkInterfacesConfigDataType = '';
  protected $srIovConfigType = BareMetalSrIovConfig::class;
  protected $srIovConfigDataType = '';

  
  public function setAdvancedNetworking($advancedNetworking)
  {
    $this->advancedNetworking = $advancedNetworking;
  }
  
  public function getAdvancedNetworking()
  {
    return $this->advancedNetworking;
  }
  
  public function setIslandModeCidr(BareMetalIslandModeCidrConfig $islandModeCidr)
  {
    $this->islandModeCidr = $islandModeCidr;
  }
  
  public function getIslandModeCidr()
  {
    return $this->islandModeCidr;
  }
  
  public function setMultipleNetworkInterfacesConfig(BareMetalMultipleNetworkInterfacesConfig $multipleNetworkInterfacesConfig)
  {
    $this->multipleNetworkInterfacesConfig = $multipleNetworkInterfacesConfig;
  }
  
  public function getMultipleNetworkInterfacesConfig()
  {
    return $this->multipleNetworkInterfacesConfig;
  }
  
  public function setSrIovConfig(BareMetalSrIovConfig $srIovConfig)
  {
    $this->srIovConfig = $srIovConfig;
  }
  
  public function getSrIovConfig()
  {
    return $this->srIovConfig;
  }
}


class_alias(BareMetalNetworkConfig::class, 'Google_Service_GKEOnPrem_BareMetalNetworkConfig');
