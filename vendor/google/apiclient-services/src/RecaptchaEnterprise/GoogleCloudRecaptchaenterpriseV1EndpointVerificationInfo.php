<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1EndpointVerificationInfo extends \Google\Model
{
  
  public $emailAddress;
  
  public $lastVerificationTime;
  
  public $phoneNumber;
  
  public $requestToken;

  
  public function setEmailAddress($emailAddress)
  {
    $this->emailAddress = $emailAddress;
  }
  
  public function getEmailAddress()
  {
    return $this->emailAddress;
  }
  
  public function setLastVerificationTime($lastVerificationTime)
  {
    $this->lastVerificationTime = $lastVerificationTime;
  }
  
  public function getLastVerificationTime()
  {
    return $this->lastVerificationTime;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
  
  public function setRequestToken($requestToken)
  {
    $this->requestToken = $requestToken;
  }
  
  public function getRequestToken()
  {
    return $this->requestToken;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1EndpointVerificationInfo::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1EndpointVerificationInfo');
