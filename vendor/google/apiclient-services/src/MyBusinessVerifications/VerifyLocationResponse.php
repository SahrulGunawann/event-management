<?php


namespace Google\Service\MyBusinessVerifications;

class VerifyLocationResponse extends \Google\Model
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


class_alias(VerifyLocationResponse::class, 'Google_Service_MyBusinessVerifications_VerifyLocationResponse');
