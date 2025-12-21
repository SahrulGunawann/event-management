<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminLoadBalancerConfig extends \Google\Model
{
  protected $bgpLbConfigType = BareMetalAdminBgpLbConfig::class;
  protected $bgpLbConfigDataType = '';
  protected $manualLbConfigType = BareMetalAdminManualLbConfig::class;
  protected $manualLbConfigDataType = '';
  protected $portConfigType = BareMetalAdminPortConfig::class;
  protected $portConfigDataType = '';
  protected $vipConfigType = BareMetalAdminVipConfig::class;
  protected $vipConfigDataType = '';

  
  public function setBgpLbConfig(BareMetalAdminBgpLbConfig $bgpLbConfig)
  {
    $this->bgpLbConfig = $bgpLbConfig;
  }
  
  public function getBgpLbConfig()
  {
    return $this->bgpLbConfig;
  }
  
  public function setManualLbConfig(BareMetalAdminManualLbConfig $manualLbConfig)
  {
    $this->manualLbConfig = $manualLbConfig;
  }
  
  public function getManualLbConfig()
  {
    return $this->manualLbConfig;
  }
  
  public function setPortConfig(BareMetalAdminPortConfig $portConfig)
  {
    $this->portConfig = $portConfig;
  }
  
  public function getPortConfig()
  {
    return $this->portConfig;
  }
  
  public function setVipConfig(BareMetalAdminVipConfig $vipConfig)
  {
    $this->vipConfig = $vipConfig;
  }
  
  public function getVipConfig()
  {
    return $this->vipConfig;
  }
}


class_alias(BareMetalAdminLoadBalancerConfig::class, 'Google_Service_GKEOnPrem_BareMetalAdminLoadBalancerConfig');
