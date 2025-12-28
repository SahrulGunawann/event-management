<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminNetworkConfig extends \Google\Model
{
  
  public $advancedNetworking;
  protected $islandModeCidrType = BareMetalAdminIslandModeCidrConfig::class;
  protected $islandModeCidrDataType = '';
  protected $multipleNetworkInterfacesConfigType = BareMetalAdminMultipleNetworkInterfacesConfig::class;
  protected $multipleNetworkInterfacesConfigDataType = '';

  
  public function setAdvancedNetworking($advancedNetworking)
  {
    $this->advancedNetworking = $advancedNetworking;
  }
  
  public function getAdvancedNetworking()
  {
    return $this->advancedNetworking;
  }
  
  public function setIslandModeCidr(BareMetalAdminIslandModeCidrConfig $islandModeCidr)
  {
    $this->islandModeCidr = $islandModeCidr;
  }
  
  public function getIslandModeCidr()
  {
    return $this->islandModeCidr;
  }
  
  public function setMultipleNetworkInterfacesConfig(BareMetalAdminMultipleNetworkInterfacesConfig $multipleNetworkInterfacesConfig)
  {
    $this->multipleNetworkInterfacesConfig = $multipleNetworkInterfacesConfig;
  }
  
  public function getMultipleNetworkInterfacesConfig()
  {
    return $this->multipleNetworkInterfacesConfig;
  }
}


class_alias(BareMetalAdminNetworkConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminNetworkConfig');
