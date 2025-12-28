<?php


namespace Google\Service\DisplayVideo;

class AdvertiserGeneralConfig extends \Google\Model
{
  
  public $currencyCode;
  
  public $domainUrl;
  
  public $timeZone;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDomainUrl($domainUrl)
  {
    $this->domainUrl = $domainUrl;
  }
  
  public function getDomainUrl()
  {
    return $this->domainUrl;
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


class_alias(AdvertiserGeneralConfig::class, 'Google_Service_DisplayVideo_AdvertiserGeneralConfig');
