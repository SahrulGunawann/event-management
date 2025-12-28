<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaLanguageInfo extends \Google\Model
{
  
  public $language;
  
  public $languageCode;
  
  public $normalizedLanguageCode;
  
  public $region;

  
  public function setLanguage($language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setNormalizedLanguageCode($normalizedLanguageCode)
  {
    $this->normalizedLanguageCode = $normalizedLanguageCode;
  }
  
  public function getNormalizedLanguageCode()
  {
    return $this->normalizedLanguageCode;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaLanguageInfo::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaLanguageInfo');
