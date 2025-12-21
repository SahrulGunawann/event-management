<?php


namespace Google\Service\Localservices;

class GoogleAdsHomeservicesLocalservicesV1PhoneLead extends \Google\Model
{
  
  public $chargedCallTimestamp;
  
  public $chargedConnectedCallDurationSeconds;
  
  public $consumerPhoneNumber;

  
  public function setChargedCallTimestamp($chargedCallTimestamp)
  {
    $this->chargedCallTimestamp = $chargedCallTimestamp;
  }
  
  public function getChargedCallTimestamp()
  {
    return $this->chargedCallTimestamp;
  }
  
  public function setChargedConnectedCallDurationSeconds($chargedConnectedCallDurationSeconds)
  {
    $this->chargedConnectedCallDurationSeconds = $chargedConnectedCallDurationSeconds;
  }
  
  public function getChargedConnectedCallDurationSeconds()
  {
    return $this->chargedConnectedCallDurationSeconds;
  }
  
  public function setConsumerPhoneNumber($consumerPhoneNumber)
  {
    $this->consumerPhoneNumber = $consumerPhoneNumber;
  }
  
  public function getConsumerPhoneNumber()
  {
    return $this->consumerPhoneNumber;
  }
}


class_alias(GoogleAdsHomeservicesLocalservicesV1PhoneLead::class, 'Google_Service_Localservices_GoogleAdsHomeservicesLocalservicesV1PhoneLead');
