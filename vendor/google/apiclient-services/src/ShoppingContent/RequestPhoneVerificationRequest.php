<?php


namespace Google\Service\ShoppingContent;

class RequestPhoneVerificationRequest extends \Google\Model
{
  
  public const PHONE_VERIFICATION_METHOD_PHONE_VERIFICATION_METHOD_UNSPECIFIED = 'PHONE_VERIFICATION_METHOD_UNSPECIFIED';
  
  public const PHONE_VERIFICATION_METHOD_SMS = 'SMS';
  
  public const PHONE_VERIFICATION_METHOD_PHONE_CALL = 'PHONE_CALL';
  
  public $languageCode;
  
  public $phoneNumber;
  
  public $phoneRegionCode;
  
  public $phoneVerificationMethod;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setPhoneRegionCode($phoneRegionCode)
  {
    $this->phoneRegionCode = $phoneRegionCode;
  }
  
  public function getPhoneRegionCode()
  {
    return $this->phoneRegionCode;
  }
  
  public function setPhoneVerificationMethod($phoneVerificationMethod)
  {
    $this->phoneVerificationMethod = $phoneVerificationMethod;
  }
  
  public function getPhoneVerificationMethod()
  {
    return $this->phoneVerificationMethod;
  }
}


class_alias(RequestPhoneVerificationRequest::class, 'Google_Service_ShoppingContent_RequestPhoneVerificationRequest');
