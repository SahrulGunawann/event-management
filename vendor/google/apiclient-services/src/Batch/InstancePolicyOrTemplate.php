<?php


namespace Google\Service\Batch;

class InstancePolicyOrTemplate extends \Google\Model
{
  
  public $blockProjectSshKeys;
  
  public $installGpuDrivers;
  
  public $installOpsAgent;
  
  public $instanceTemplate;
  protected $policyType = InstancePolicy::class;
  protected $policyDataType = '';

  
  public function setBlockProjectSshKeys($blockProjectSshKeys)
  {
    $this->blockProjectSshKeys = $blockProjectSshKeys;
  }
  
  public function getBlockProjectSshKeys()
  {
    return $this->blockProjectSshKeys;
  }
  
  public function setInstallGpuDrivers($installGpuDrivers)
  {
    $this->installGpuDrivers = $installGpuDrivers;
  }
  
  public function getInstallGpuDrivers()
  {
    return $this->installGpuDrivers;
  }
  
  public function setInstallOpsAgent($installOpsAgent)
  {
    $this->installOpsAgent = $installOpsAgent;
  }
  
  public function getInstallOpsAgent()
  {
    return $this->installOpsAgent;
  }
  
  public function setInstanceTemplate($instanceTemplate)
  {
    $this->instanceTemplate = $instanceTemplate;
  }
  
  public function getInstanceTemplate()
  {
    return $this->instanceTemplate;
  }
  
  public function setPolicy(InstancePolicy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(InstancePolicyOrTemplate::class, 'Google_Service_Batch_InstancePolicyOrTemplate');
