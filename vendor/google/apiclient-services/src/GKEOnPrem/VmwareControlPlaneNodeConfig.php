<?php


namespace Google\Service\GKEOnPrem;

class VmwareControlPlaneNodeConfig extends \Google\Model
{
  protected $autoResizeConfigType = VmwareAutoResizeConfig::class;
  protected $autoResizeConfigDataType = '';
  
  public $cpus;
  
  public $memory;
  
  public $replicas;
  protected $vsphereConfigType = VmwareControlPlaneVsphereConfig::class;
  protected $vsphereConfigDataType = '';

  
  public function setAutoResizeConfig(VmwareAutoResizeConfig $autoResizeConfig)
  {
    $this->autoResizeConfig = $autoResizeConfig;
  }
  
  public function getAutoResizeConfig()
  {
    return $this->autoResizeConfig;
  }
  
  public function setCpus($cpus)
  {
    $this->cpus = $cpus;
  }
  
  public function getCpus()
  {
    return $this->cpus;
  }
  
  public function setMemory($memory)
  {
    $this->memory = $memory;
  }
  
  public function getMemory()
  {
    return $this->memory;
  }
  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
  
  public function setVsphereConfig(VmwareControlPlaneVsphereConfig $vsphereConfig)
  {
    $this->vsphereConfig = $vsphereConfig;
  }
  
  public function getVsphereConfig()
  {
    return $this->vsphereConfig;
  }
}


class_alias(VmwareControlPlaneNodeConfig::class, 'Google_Service_GKEOnPrem_VmwareControlPlaneNodeConfig');
