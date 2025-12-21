<?php


namespace Google\Service\SQLAdmin;

class UserPasswordValidationPolicy extends \Google\Model
{
  
  public $allowedFailedAttempts;
  
  public $enableFailedAttemptsCheck;
  
  public $enablePasswordVerification;
  
  public $passwordExpirationDuration;
  protected $statusType = PasswordStatus::class;
  protected $statusDataType = '';

  
  public function setAllowedFailedAttempts($allowedFailedAttempts)
  {
    $this->allowedFailedAttempts = $allowedFailedAttempts;
  }
  
  public function getAllowedFailedAttempts()
  {
    return $this->allowedFailedAttempts;
  }
  
  public function setEnableFailedAttemptsCheck($enableFailedAttemptsCheck)
  {
    $this->enableFailedAttemptsCheck = $enableFailedAttemptsCheck;
  }
  
  public function getEnableFailedAttemptsCheck()
  {
    return $this->enableFailedAttemptsCheck;
  }
  
  public function setEnablePasswordVerification($enablePasswordVerification)
  {
    $this->enablePasswordVerification = $enablePasswordVerification;
  }
  
  public function getEnablePasswordVerification()
  {
    return $this->enablePasswordVerification;
  }
  
  public function setPasswordExpirationDuration($passwordExpirationDuration)
  {
    $this->passwordExpirationDuration = $passwordExpirationDuration;
  }
  
  public function getPasswordExpirationDuration()
  {
    return $this->passwordExpirationDuration;
  }
  
  public function setStatus(PasswordStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(UserPasswordValidationPolicy::class, 'Google_Service_SQLAdmin_UserPasswordValidationPolicy');
