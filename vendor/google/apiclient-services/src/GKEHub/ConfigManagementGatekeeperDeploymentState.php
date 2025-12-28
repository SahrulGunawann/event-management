<?php


namespace Google\Service\GKEHub;

class ConfigManagementGatekeeperDeploymentState extends \Google\Model
{
  
  public const GATEKEEPER_AUDIT_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const GATEKEEPER_AUDIT_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const GATEKEEPER_AUDIT_INSTALLED = 'INSTALLED';
  
  public const GATEKEEPER_AUDIT_ERROR = 'ERROR';
  
  public const GATEKEEPER_AUDIT_PENDING = 'PENDING';
  
  public const GATEKEEPER_CONTROLLER_MANAGER_STATE_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const GATEKEEPER_CONTROLLER_MANAGER_STATE_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const GATEKEEPER_CONTROLLER_MANAGER_STATE_INSTALLED = 'INSTALLED';
  
  public const GATEKEEPER_CONTROLLER_MANAGER_STATE_ERROR = 'ERROR';
  
  public const GATEKEEPER_CONTROLLER_MANAGER_STATE_PENDING = 'PENDING';
  
  public const GATEKEEPER_MUTATION_DEPLOYMENT_STATE_UNSPECIFIED = 'DEPLOYMENT_STATE_UNSPECIFIED';
  
  public const GATEKEEPER_MUTATION_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const GATEKEEPER_MUTATION_INSTALLED = 'INSTALLED';
  
  public const GATEKEEPER_MUTATION_ERROR = 'ERROR';
  
  public const GATEKEEPER_MUTATION_PENDING = 'PENDING';
  
  public $gatekeeperAudit;
  
  public $gatekeeperControllerManagerState;
  
  public $gatekeeperMutation;

  
  public function setGatekeeperAudit($gatekeeperAudit)
  {
    $this->gatekeeperAudit = $gatekeeperAudit;
  }
  
  public function getGatekeeperAudit()
  {
    return $this->gatekeeperAudit;
  }
  
  public function setGatekeeperControllerManagerState($gatekeeperControllerManagerState)
  {
    $this->gatekeeperControllerManagerState = $gatekeeperControllerManagerState;
  }
  
  public function getGatekeeperControllerManagerState()
  {
    return $this->gatekeeperControllerManagerState;
  }
  
  public function setGatekeeperMutation($gatekeeperMutation)
  {
    $this->gatekeeperMutation = $gatekeeperMutation;
  }
  
  public function getGatekeeperMutation()
  {
    return $this->gatekeeperMutation;
  }
}


class_alias(ConfigManagementGatekeeperDeploymentState::class, 'Google_Service_GKEHub_ConfigManagementGatekeeperDeploymentState');
