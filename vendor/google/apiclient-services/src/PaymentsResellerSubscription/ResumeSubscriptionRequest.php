<?php


namespace Google\Service\PaymentsResellerSubscription;

class ResumeSubscriptionRequest extends \Google\Model
{
  
  public const RESUME_MODE_RESUME_MODE_UNSPECIFIED = 'RESUME_MODE_UNSPECIFIED';
  
  public const RESUME_MODE_RESUME_MODE_CYCLE_OPTIONS = 'RESUME_MODE_CYCLE_OPTIONS';
  
  public const RESUME_MODE_RESUME_MODE_RESTORE_EXISTING_BILLING_SCHEDULE = 'RESUME_MODE_RESTORE_EXISTING_BILLING_SCHEDULE';
  protected $cycleOptionsType = CycleOptions::class;
  protected $cycleOptionsDataType = '';
  
  public $resumeMode;

  
  public function setCycleOptions(CycleOptions $cycleOptions)
  {
    $this->cycleOptions = $cycleOptions;
  }
  
  public function getCycleOptions()
  {
    return $this->cycleOptions;
  }
  
  public function setResumeMode($resumeMode)
  {
    $this->resumeMode = $resumeMode;
  }
  
  public function getResumeMode()
  {
    return $this->resumeMode;
  }
}


class_alias(ResumeSubscriptionRequest::class, 'Google_Service_PaymentsResellerSubscription_ResumeSubscriptionRequest');
