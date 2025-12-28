<?php


namespace Google\Service\ShoppingContent;

class VerifyPhoneNumberRequest extends \Google\Model
{
  
  public const PHONE_VERIFICATION_METHOD_PHONE_VERIFICATION_METHOD_UNSPECIFIED = 'PHONE_VERIFICATION_METHOD_UNSPECIFIED';
  
  public const PHONE_VERIFICATION_METHOD_SMS = 'SMS';
  
  public const PHONE_VERIFICATION_METHOD_PHONE_CALL = 'PHONE_CALL';
  
  public $phoneVerificationMethod;
  
  public $verificationCode;
  
  public $verificationId;

  
  public function setPhoneVerificationMethod($phoneVerificationMethod)
  {
    $this->phoneVerificationMethod = $phoneVerificationMethod;
  }
  
  public function getPhoneVerificationMethod()
  {
    return $this->phoneVerificationMethod;
  }
  
  public function setVerificationCode($verificationCode)
  {
    $this->verificationCode = $verificationCode;
  }
  
  public function getVerificationCode()
  {
    return $this->verificationCode;
  }
  
  public function setVerificationId($verificationId)
  {
    $this->verificationId = $verificationId;
  }
  
  public function getVerificationId()
  {
    return $this->verificationId;
  }
}


class_alias(VerifyPhoneNumberRequest::class, 'Google_Service_ShoppingContent_VerifyPhoneNumberRequest');
