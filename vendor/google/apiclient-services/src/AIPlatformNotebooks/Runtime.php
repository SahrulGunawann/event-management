<?php


namespace Google\Service\AIPlatformNotebooks;

class Runtime extends \Google\Model
{
  protected $accessConfigType = RuntimeAccessConfig::class;
  protected $accessConfigDataType = '';
  public $accessConfig;
  
  public $createTime;
  
  public $healthState;
  
  public $labels = [];
  protected $metricsType = RuntimeMetrics::class;
  protected $metricsDataType = '';
  public $metrics;
  
  public $name;
  protected $softwareConfigType = RuntimeSoftwareConfig::class;
  protected $softwareConfigDataType = '';
  public $softwareConfig;
  
  public $state;
  
  public $updateTime;
  protected $virtualMachineType = VirtualMachine::class;
  protected $virtualMachineDataType = '';
  public $virtualMachine;

  
  public function setAccessConfig(RuntimeAccessConfig $accessConfig)
  {
    $this->accessConfig = $accessConfig;
  }
  
  public function getAccessConfig()
  {
    return $this->accessConfig;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setHealthState($healthState)
  {
    $this->healthState = $healthState;
  }
  
  public function getHealthState()
  {
    return $this->healthState;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetrics(RuntimeMetrics $metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSoftwareConfig(RuntimeSoftwareConfig $softwareConfig)
  {
    $this->softwareConfig = $softwareConfig;
  }
  
  public function getSoftwareConfig()
  {
    return $this->softwareConfig;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setVirtualMachine(VirtualMachine $virtualMachine)
  {
    $this->virtualMachine = $virtualMachine;
  }
  
  public function getVirtualMachine()
  {
    return $this->virtualMachine;
  }
}


class_alias(Runtime::class, 'Google_Service_AIPlatformNotebooks_Runtime');
