<?php


namespace Google\Service\AndroidPublisher;

class TrackTargetedCountry extends \Google\Model
{
  
  public $countryCode;

  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
}


class_alias(TrackTargetedCountry::class, 'Google_Service_AndroidPublisher_TrackTargetedCountry');
