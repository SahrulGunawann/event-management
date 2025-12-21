<?php


namespace Google\Service\RecaptchaEnterprise;

class GoogleCloudRecaptchaenterpriseV1PhoneAuthenticationEvent extends \Google\Model
{
  
  public $eventTime;
  
  public $phoneNumber;

  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setPhoneNumber($phoneNumber)
  {
    $this->phoneNumber = $phoneNumber;
  }
  
  public function getPhoneNumber()
  {
    return $this->phoneNumber;
  }
}


class_alias(GoogleCloudRecaptchaenterpriseV1PhoneAuthenticationEvent::class, 'Google_Service_RecaptchaEnterprise_GoogleCloudRecaptchaenterpriseV1PhoneAuthenticationEvent');
