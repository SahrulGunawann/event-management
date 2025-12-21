<?php


namespace Google\Service\Appengine;

class Reasons extends \Google\Model
{
  
  public const ABUSE_ABUSE_UNKNOWN_REASON = 'ABUSE_UNKNOWN_REASON';
  
  public const ABUSE_ABUSE_CONTROL_PLANE_SYNC = 'ABUSE_CONTROL_PLANE_SYNC';
  
  public const ABUSE_SUSPEND = 'SUSPEND';
  
  public const ABUSE_REINSTATE = 'REINSTATE';
  
  public const BILLING_BILLING_UNKNOWN_REASON = 'BILLING_UNKNOWN_REASON';
  
  public const BILLING_BILLING_CONTROL_PLANE_SYNC = 'BILLING_CONTROL_PLANE_SYNC';
  
  public const BILLING_PROBATION = 'PROBATION';
  
  public const BILLING_CLOSE = 'CLOSE';
  
  public const BILLING_OPEN = 'OPEN';
  
  public const DATA_GOVERNANCE_DATA_GOVERNANCE_UNKNOWN_REASON = 'DATA_GOVERNANCE_UNKNOWN_REASON';
  
  public const DATA_GOVERNANCE_DATA_GOVERNANCE_CONTROL_PLANE_SYNC = 'DATA_GOVERNANCE_CONTROL_PLANE_SYNC';
  
  public const DATA_GOVERNANCE_HIDE = 'HIDE';
  
  public const DATA_GOVERNANCE_UNHIDE = 'UNHIDE';
  
  public const DATA_GOVERNANCE_PURGE = 'PURGE';
  
  public const SERVICE_ACTIVATION_SERVICE_ACTIVATION_STATUS_UNSPECIFIED = 'SERVICE_ACTIVATION_STATUS_UNSPECIFIED';
  
  public const SERVICE_ACTIVATION_SERVICE_ACTIVATION_ENABLED = 'SERVICE_ACTIVATION_ENABLED';
  
  public const SERVICE_ACTIVATION_SERVICE_ACTIVATION_DISABLED = 'SERVICE_ACTIVATION_DISABLED';
  
  public const SERVICE_ACTIVATION_SERVICE_ACTIVATION_DISABLED_FULL = 'SERVICE_ACTIVATION_DISABLED_FULL';
  
  public const SERVICE_ACTIVATION_SERVICE_ACTIVATION_UNKNOWN_REASON = 'SERVICE_ACTIVATION_UNKNOWN_REASON';
  
  public const SERVICE_MANAGEMENT_SERVICE_MANAGEMENT_UNKNOWN_REASON = 'SERVICE_MANAGEMENT_UNKNOWN_REASON';
  
  public const SERVICE_MANAGEMENT_SERVICE_MANAGEMENT_CONTROL_PLANE_SYNC = 'SERVICE_MANAGEMENT_CONTROL_PLANE_SYNC';
  
  public const SERVICE_MANAGEMENT_ACTIVATION = 'ACTIVATION';
  
  public const SERVICE_MANAGEMENT_PREPARE_DEACTIVATION = 'PREPARE_DEACTIVATION';
  
  public const SERVICE_MANAGEMENT_ABORT_DEACTIVATION = 'ABORT_DEACTIVATION';
  
  public const SERVICE_MANAGEMENT_COMMIT_DEACTIVATION = 'COMMIT_DEACTIVATION';
  
  public $abuse;
  
  public $billing;
  
  public $dataGovernance;
  
  public $serviceActivation;
  
  public $serviceManagement;

  
  public function setAbuse($abuse)
  {
    $this->abuse = $abuse;
  }
  
  public function getAbuse()
  {
    return $this->abuse;
  }
  
  public function setBilling($billing)
  {
    $this->billing = $billing;
  }
  
  public function getBilling()
  {
    return $this->billing;
  }
  
  public function setDataGovernance($dataGovernance)
  {
    $this->dataGovernance = $dataGovernance;
  }
  
  public function getDataGovernance()
  {
    return $this->dataGovernance;
  }
  
  public function setServiceActivation($serviceActivation)
  {
    $this->serviceActivation = $serviceActivation;
  }
  
  public function getServiceActivation()
  {
    return $this->serviceActivation;
  }
  
  public function setServiceManagement($serviceManagement)
  {
    $this->serviceManagement = $serviceManagement;
  }
  
  public function getServiceManagement()
  {
    return $this->serviceManagement;
  }
}


class_alias(Reasons::class, 'Google_Service_Appengine_Reasons');
