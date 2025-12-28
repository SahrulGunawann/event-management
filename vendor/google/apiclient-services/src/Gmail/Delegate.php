<?php


namespace Google\Service\Gmail;

class Delegate extends \Google\Model
{
  
  public const VERIFICATION_STATUS_verificationStatusUnspecified = 'verificationStatusUnspecified';
  
  public const VERIFICATION_STATUS_accepted = 'accepted';
  
  public const VERIFICATION_STATUS_pending = 'pending';
  
  public const VERIFICATION_STATUS_rejected = 'rejected';
  
  public const VERIFICATION_STATUS_expired = 'expired';
  
  public $delegateEmail;
  
  public $verificationStatus;

  
  public function setDelegateEmail($delegateEmail)
  {
    $this->delegateEmail = $delegateEmail;
  }
  
  public function getDelegateEmail()
  {
    return $this->delegateEmail;
  }
  
  public function setVerificationStatus($verificationStatus)
  {
    $this->verificationStatus = $verificationStatus;
  }
  
  public function getVerificationStatus()
  {
    return $this->verificationStatus;
  }
}


class_alias(Delegate::class, 'Google_Service_Gmail_Delegate');
