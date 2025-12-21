<?php


namespace Google\Service\AdMob;

class LocalizationSettings extends \Google\Model
{
  
  public $currencyCode;
  
  public $languageCode;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
}


class_alias(LocalizationSettings::class, 'Google_Service_AdMob_LocalizationSettings');
