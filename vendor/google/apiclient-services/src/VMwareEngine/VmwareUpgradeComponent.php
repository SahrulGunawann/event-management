<?php


namespace Google\Service\VMwareEngine;

class VmwareUpgradeComponent extends \Google\Model
{
  
  public const COMPONENT_TYPE_VMWARE_COMPONENT_TYPE_UNSPECIFIED = 'VMWARE_COMPONENT_TYPE_UNSPECIFIED';
  
  public const COMPONENT_TYPE_VCENTER = 'VCENTER';
  
  public const COMPONENT_TYPE_ESXI = 'ESXI';
  
  public const COMPONENT_TYPE_NSXT_UC = 'NSXT_UC';
  
  public const COMPONENT_TYPE_NSXT_EDGE = 'NSXT_EDGE';
  
  public const COMPONENT_TYPE_NSXT_MGR = 'NSXT_MGR';
  
  public const COMPONENT_TYPE_HCX = 'HCX';
  
  public const COMPONENT_TYPE_VSAN = 'VSAN';
  
  public const COMPONENT_TYPE_DVS = 'DVS';
  
  public const COMPONENT_TYPE_NAMESERVER_VM = 'NAMESERVER_VM';
  
  public const COMPONENT_TYPE_KMS_VM = 'KMS_VM';
  
  public const COMPONENT_TYPE_WITNESS_VM = 'WITNESS_VM';
  
  public const COMPONENT_TYPE_NSXT = 'NSXT';
  
  public const COMPONENT_TYPE_CLUSTER = 'CLUSTER';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_NOT_STARTED = 'NOT_STARTED';
  
  public const STATE_NOT_APPLICABLE = 'NOT_APPLICABLE';
  
  public $componentType;
  
  public $state;

  
  public function setComponentType($componentType)
  {
    $this->componentType = $componentType;
  }
  
  public function getComponentType()
  {
    return $this->componentType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(VmwareUpgradeComponent::class, 'Google_Service_VMwareEngine_VmwareUpgradeComponent');
