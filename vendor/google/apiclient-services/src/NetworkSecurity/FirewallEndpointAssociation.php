<?php


namespace Google\Service\NetworkSecurity;

class FirewallEndpointAssociation extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_INACTIVE = 'INACTIVE';
  
  public const STATE_ORPHAN = 'ORPHAN';
  
  public $createTime;
  
  public $disabled;
  
  public $firewallEndpoint;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $reconciling;
  
  public $state;
  
  public $tlsInspectionPolicy;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setFirewallEndpoint($firewallEndpoint)
  {
    $this->firewallEndpoint = $firewallEndpoint;
  }
  
  public function getFirewallEndpoint()
  {
    return $this->firewallEndpoint;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTlsInspectionPolicy($tlsInspectionPolicy)
  {
    $this->tlsInspectionPolicy = $tlsInspectionPolicy;
  }
  
  public function getTlsInspectionPolicy()
  {
    return $this->tlsInspectionPolicy;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(FirewallEndpointAssociation::class, 'Google_Service_NetworkSecurity_FirewallEndpointAssociation');
