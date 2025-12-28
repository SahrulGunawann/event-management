<?php


namespace Google\Service\AIPlatformNotebooks;

class VirtualMachine extends \Google\Model
{
  
  public $instanceId;
  
  public $instanceName;
  protected $virtualMachineConfigType = VirtualMachineConfig::class;
  protected $virtualMachineConfigDataType = '';
  public $virtualMachineConfig;

  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
  
  public function setInstanceName($instanceName)
  {
    $this->instanceName = $instanceName;
  }
  
  public function getInstanceName()
  {
    return $this->instanceName;
  }
  
  public function setVirtualMachineConfig(VirtualMachineConfig $virtualMachineConfig)
  {
    $this->virtualMachineConfig = $virtualMachineConfig;
  }
  
  public function getVirtualMachineConfig()
  {
    return $this->virtualMachineConfig;
  }
}


class_alias(VirtualMachine::class, 'Google_Service_AIPlatformNotebooks_VirtualMachine');
