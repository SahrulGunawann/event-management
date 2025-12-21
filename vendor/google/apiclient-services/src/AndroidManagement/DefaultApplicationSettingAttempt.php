<?php


namespace Google\Service\AndroidManagement;

class DefaultApplicationSettingAttempt extends \Google\Model
{
  
  public const ATTEMPT_OUTCOME_ATTEMPT_OUTCOME_UNSPECIFIED = 'ATTEMPT_OUTCOME_UNSPECIFIED';
  
  public const ATTEMPT_OUTCOME_SUCCESS = 'SUCCESS';
  
  public const ATTEMPT_OUTCOME_APP_NOT_INSTALLED = 'APP_NOT_INSTALLED';
  
  public const ATTEMPT_OUTCOME_APP_SIGNING_CERT_MISMATCH = 'APP_SIGNING_CERT_MISMATCH';
  
  public const ATTEMPT_OUTCOME_OTHER_FAILURE = 'OTHER_FAILURE';
  
  public $attemptOutcome;
  
  public $packageName;

  
  public function setAttemptOutcome($attemptOutcome)
  {
    $this->attemptOutcome = $attemptOutcome;
  }
  
  public function getAttemptOutcome()
  {
    return $this->attemptOutcome;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
}


class_alias(DefaultApplicationSettingAttempt::class, 'Google_Service_AndroidManagement_DefaultApplicationSettingAttempt');
