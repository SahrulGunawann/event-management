<?php


namespace Google\Service\GKEOnPrem;

class VmwareAdminLoadBalancerConfig extends \Google\Model
{
  protected $f5ConfigType = VmwareAdminF5BigIpConfig::class;
  protected $f5ConfigDataType = '';
  protected $manualLbConfigType = VmwareAdminManualLbConfig::class;
  protected $manualLbConfigDataType = '';
  protected $metalLbConfigType = VmwareAdminMetalLbConfig::class;
  protected $metalLbConfigDataType = '';
  protected $seesawConfigType = VmwareAdminSeesawConfig::class;
  protected $seesawConfigDataType = '';
  protected $vipConfigType = VmwareAdminVipConfig::class;
  protected $vipConfigDataType = '';

  
  public function setF5Config(VmwareAdminF5BigIpConfig $f5Config)
  {
    $this->f5Config = $f5Config;
  }
  
  public function getF5Config()
  {
    return $this->f5Config;
  }
  
  public function setManualLbConfig(VmwareAdminManualLbConfig $manualLbConfig)
  {
    $this->manualLbConfig = $manualLbConfig;
  }
  
  public function getManualLbConfig()
  {
    return $this->manualLbConfig;
  }
  
  public function setMetalLbConfig(VmwareAdminMetalLbConfig $metalLbConfig)
  {
    $this->metalLbConfig = $metalLbConfig;
  }
  
  public function getMetalLbConfig()
  {
    return $this->metalLbConfig;
  }
  
  public function setSeesawConfig(VmwareAdminSeesawConfig $seesawConfig)
  {
    $this->seesawConfig = $seesawConfig;
  }
  
  public function getSeesawConfig()
  {
    return $this->seesawConfig;
  }
  
  public function setVipConfig(VmwareAdminVipConfig $vipConfig)
  {
    $this->vipConfig = $vipConfig;
  }
  
  public function getVipConfig()
  {
    return $this->vipConfig;
  }
}


class_alias(VmwareAdminLoadBalancerConfig::class, 'Google_Service_GKEOnPrem_VmwareAdminLoadBalancerConfig');
