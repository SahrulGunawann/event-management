<?php


namespace Google\Service\Container;

class Autopilot extends \Google\Model
{
  
  public $enabled;
  protected $privilegedAdmissionConfigType = PrivilegedAdmissionConfig::class;
  protected $privilegedAdmissionConfigDataType = '';
  protected $workloadPolicyConfigType = WorkloadPolicyConfig::class;
  protected $workloadPolicyConfigDataType = '';

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setPrivilegedAdmissionConfig(PrivilegedAdmissionConfig $privilegedAdmissionConfig)
  {
    $this->privilegedAdmissionConfig = $privilegedAdmissionConfig;
  }
  
  public function getPrivilegedAdmissionConfig()
  {
    return $this->privilegedAdmissionConfig;
  }
  
  public function setWorkloadPolicyConfig(WorkloadPolicyConfig $workloadPolicyConfig)
  {
    $this->workloadPolicyConfig = $workloadPolicyConfig;
  }
  
  public function getWorkloadPolicyConfig()
  {
    return $this->workloadPolicyConfig;
  }
}


class_alias(Autopilot::class, 'Google_Service_Container_Autopilot');
