<?php


namespace Google\Service\GKEOnPrem;

class BareMetalLoadBalancerConfig extends \Google\Model
{
  protected $bgpLbConfigType = BareMetalBgpLbConfig::class;
  protected $bgpLbConfigDataType = '';
  protected $manualLbConfigType = BareMetalManualLbConfig::class;
  protected $manualLbConfigDataType = '';
  protected $metalLbConfigType = BareMetalMetalLbConfig::class;
  protected $metalLbConfigDataType = '';
  protected $portConfigType = BareMetalPortConfig::class;
  protected $portConfigDataType = '';
  protected $vipConfigType = BareMetalVipConfig::class;
  protected $vipConfigDataType = '';

  
  public function setBgpLbConfig(BareMetalBgpLbConfig $bgpLbConfig)
  {
    $this->bgpLbConfig = $bgpLbConfig;
  }
  
  public function getBgpLbConfig()
  {
    return $this->bgpLbConfig;
  }
  
  public function setManualLbConfig(BareMetalManualLbConfig $manualLbConfig)
  {
    $this->manualLbConfig = $manualLbConfig;
  }
  
  public function getManualLbConfig()
  {
    return $this->manualLbConfig;
  }
  
  public function setMetalLbConfig(BareMetalMetalLbConfig $metalLbConfig)
  {
    $this->metalLbConfig = $metalLbConfig;
  }
  
  public function getMetalLbConfig()
  {
    return $this->metalLbConfig;
  }
  
  public function setPortConfig(BareMetalPortConfig $portConfig)
  {
    $this->portConfig = $portConfig;
  }
  
  public function getPortConfig()
  {
    return $this->portConfig;
  }
  
  public function setVipConfig(BareMetalVipConfig $vipConfig)
  {
    $this->vipConfig = $vipConfig;
  }
  
  public function getVipConfig()
  {
    return $this->vipConfig;
  }
}


class_alias(BareMetalLoadBalancerConfig::class, 'Google_Service_GKEOnPrem_BareMetalLoadBalancerConfig');
