<?php


namespace Google\Service\CloudControlsPartnerService;

class WorkloadOnboardingStep extends \Google\Model
{
  
  public const COMPLETION_STATE_COMPLETION_STATE_UNSPECIFIED = 'COMPLETION_STATE_UNSPECIFIED';
  
  public const COMPLETION_STATE_PENDING = 'PENDING';
  
  public const COMPLETION_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const COMPLETION_STATE_FAILED = 'FAILED';
  
  public const COMPLETION_STATE_NOT_APPLICABLE = 'NOT_APPLICABLE';
  
  public const STEP_STEP_UNSPECIFIED = 'STEP_UNSPECIFIED';
  
  public const STEP_EKM_PROVISIONED = 'EKM_PROVISIONED';
  
  public const STEP_SIGNED_ACCESS_APPROVAL_CONFIGURED = 'SIGNED_ACCESS_APPROVAL_CONFIGURED';
  
  public $completionState;
  
  public $completionTime;
  
  public $startTime;
  
  public $step;

  
  public function setCompletionState($completionState)
  {
    $this->completionState = $completionState;
  }
  
  public function getCompletionState()
  {
    return $this->completionState;
  }
  
  public function setCompletionTime($completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setStep($step)
  {
    $this->step = $step;
  }
  
  public function getStep()
  {
    return $this->step;
  }
}


class_alias(WorkloadOnboardingStep::class, 'Google_Service_CloudControlsPartnerService_WorkloadOnboardingStep');
