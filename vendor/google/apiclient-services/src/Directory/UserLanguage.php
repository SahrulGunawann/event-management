<?php


namespace Google\Service\Directory;

class UserLanguage extends \Google\Model
{
  
  public $customLanguage;
  
  public $languageCode;
  
  public $preference;

  
  public function setCustomLanguage($customLanguage)
  {
    $this->customLanguage = $customLanguage;
  }
  
  public function getCustomLanguage()
  {
    return $this->customLanguage;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setPreference($preference)
  {
    $this->preference = $preference;
  }
  
  public function getPreference()
  {
    return $this->preference;
  }
}


class_alias(UserLanguage::class, 'Google_Service_Directory_UserLanguage');
