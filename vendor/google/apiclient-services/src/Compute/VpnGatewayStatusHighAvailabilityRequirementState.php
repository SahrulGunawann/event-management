<?php


namespace Google\Service\Compute;

class VpnGatewayStatusHighAvailabilityRequirementState extends \Google\Model
{
  
  public const STATE_CONNECTION_REDUNDANCY_MET = 'CONNECTION_REDUNDANCY_MET';
  
  public const STATE_CONNECTION_REDUNDANCY_NOT_MET = 'CONNECTION_REDUNDANCY_NOT_MET';
  public const UNSATISFIED_REASON_INCOMPLETE_TUNNELS_COVERAGE = 'INCOMPLETE_TUNNELS_COVERAGE';
  
  public $state;
  
  public $unsatisfiedReason;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUnsatisfiedReason($unsatisfiedReason)
  {
    $this->unsatisfiedReason = $unsatisfiedReason;
  }
  
  public function getUnsatisfiedReason()
  {
    return $this->unsatisfiedReason;
  }
}


class_alias(VpnGatewayStatusHighAvailabilityRequirementState::class, 'Google_Service_Compute_VpnGatewayStatusHighAvailabilityRequirementState');
