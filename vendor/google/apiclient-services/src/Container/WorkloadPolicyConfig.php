<?php


namespace Google\Service\Container;

class WorkloadPolicyConfig extends \Google\Model
{
  
  public $allowNetAdmin;
  
  public $autopilotCompatibilityAuditingEnabled;

  
  public function setAllowNetAdmin($allowNetAdmin)
  {
    $this->allowNetAdmin = $allowNetAdmin;
  }
  
  public function getAllowNetAdmin()
  {
    return $this->allowNetAdmin;
  }
  
  public function setAutopilotCompatibilityAuditingEnabled($autopilotCompatibilityAuditingEnabled)
  {
    $this->autopilotCompatibilityAuditingEnabled = $autopilotCompatibilityAuditingEnabled;
  }
  
  public function getAutopilotCompatibilityAuditingEnabled()
  {
    return $this->autopilotCompatibilityAuditingEnabled;
  }
}


class_alias(WorkloadPolicyConfig::class, 'Google_Service_Container_WorkloadPolicyConfig');
