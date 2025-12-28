<?php


namespace Google\Service\CloudSearch;

class UniversalPhoneAccess extends \Google\Model
{
  
  public $pin;
  
  public $pstnInfoUrl;

  
  public function setPin($pin)
  {
    $this->pin = $pin;
  }
  
  public function getPin()
  {
    return $this->pin;
  }
  
  public function setPstnInfoUrl($pstnInfoUrl)
  {
    $this->pstnInfoUrl = $pstnInfoUrl;
  }
  
  public function getPstnInfoUrl()
  {
    return $this->pstnInfoUrl;
  }
}


class_alias(UniversalPhoneAccess::class, 'Google_Service_CloudSearch_UniversalPhoneAccess');
