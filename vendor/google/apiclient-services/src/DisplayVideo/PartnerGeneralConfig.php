<?php


namespace Google\Service\DisplayVideo;

class PartnerGeneralConfig extends \Google\Model
{
  
  public $currencyCode;
  
  public $timeZone;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(PartnerGeneralConfig::class, 'Google_Service_DisplayVideo_PartnerGeneralConfig');
