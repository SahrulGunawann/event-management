<?php


namespace Google\Service\MyBusinessBusinessInformation;

class ChainName extends \Google\Model
{
  
  public $displayName;
  
  public $languageCode;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(ChainName::class, 'Google_Service_MyBusinessBusinessInformation_ChainName');
