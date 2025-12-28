<?php


namespace Google\Service\GKEHub;

class PolicyControllerOnClusterState extends \Google\Model
{
  
  public const STATE_LIFECYCLE_STATE_UNSPECIFIED = 'LIFECYCLE_STATE_UNSPECIFIED';
  
  public const STATE_NOT_INSTALLED = 'NOT_INSTALLED';
  
  public const STATE_INSTALLING = 'INSTALLING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DECOMMISSIONING = 'DECOMMISSIONING';
  
  public const STATE_CLUSTER_ERROR = 'CLUSTER_ERROR';
  
  public const STATE_HUB_ERROR = 'HUB_ERROR';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_DETACHED = 'DETACHED';
  
  public $details;
  
  public $state;

  
  public function setDetails($details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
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


class_alias(PolicyControllerOnClusterState::class, 'Google_Service_GKEHub_PolicyControllerOnClusterState');
