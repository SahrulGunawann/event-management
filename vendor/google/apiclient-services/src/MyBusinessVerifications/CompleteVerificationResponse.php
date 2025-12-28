<?php


namespace Google\Service\MyBusinessVerifications;

class CompleteVerificationResponse extends \Google\Model
{
  protected $verificationType = Verification::class;
  protected $verificationDataType = '';

  
  public function setVerification(Verification $verification)
  {
    $this->verification = $verification;
  }
  
  public function getVerification()
  {
    return $this->verification;
  }
}


class_alias(CompleteVerificationResponse::class, 'Google_Service_MyBusinessVerifications_CompleteVerificationResponse');
