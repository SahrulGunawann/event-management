<?php


namespace Google\Service\Gmail;

class ForwardingAddress extends \Google\Model
{
  
  public const VERIFICATION_STATUS_verificationStatusUnspecified = 'verificationStatusUnspecified';
  
  public const VERIFICATION_STATUS_accepted = 'accepted';
  
  public const VERIFICATION_STATUS_pending = 'pending';
  
  public $forwardingEmail;
  
  public $verificationStatus;

  
  public function setForwardingEmail($forwardingEmail)
  {
    $this->forwardingEmail = $forwardingEmail;
  }
  
  public function getForwardingEmail()
  {
    return $this->forwardingEmail;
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


class_alias(ForwardingAddress::class, 'Google_Service_Gmail_ForwardingAddress');
