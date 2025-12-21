<?php


namespace Google\Service\GKEOnPrem;

class VmwareLoadBalancerConfig extends \Google\Model
{
  protected $f5ConfigType = VmwareF5BigIpConfig::class;
  protected $f5ConfigDataType = '';
  protected $manualLbConfigType = VmwareManualLbConfig::class;
  protected $manualLbConfigDataType = '';
  protected $metalLbConfigType = VmwareMetalLbConfig::class;
  protected $metalLbConfigDataType = '';
  protected $seesawConfigType = VmwareSeesawConfig::class;
  protected $seesawConfigDataType = '';
  protected $vipConfigType = VmwareVipConfig::class;
  protected $vipConfigDataType = '';

  
  public function setF5Config(VmwareF5BigIpConfig $f5Config)
  {
    $this->f5Config = $f5Config;
  }
  
  public function getF5Config()
  {
    return $this->f5Config;
  }
  
  public function setManualLbConfig(VmwareManualLbConfig $manualLbConfig)
  {
    $this->manualLbConfig = $manualLbConfig;
  }
  
  public function getManualLbConfig()
  {
    return $this->manualLbConfig;
  }
  
  public function setMetalLbConfig(VmwareMetalLbConfig $metalLbConfig)
  {
    $this->metalLbConfig = $metalLbConfig;
  }
  
  public function getMetalLbConfig()
  {
    return $this->metalLbConfig;
  }
  
  public function setSeesawConfig(VmwareSeesawConfig $seesawConfig)
  {
    $this->seesawConfig = $seesawConfig;
  }
  
  public function getSeesawConfig()
  {
    return $this->seesawConfig;
  }
  
  public function setVipConfig(VmwareVipConfig $vipConfig)
  {
    $this->vipConfig = $vipConfig;
  }
  
  public function getVipConfig()
  {
    return $this->vipConfig;
  }
}


class_alias(VmwareLoadBalancerConfig::class, 'Google_Service_GKEOnPrem_VmwareLoadBalancerConfig');
