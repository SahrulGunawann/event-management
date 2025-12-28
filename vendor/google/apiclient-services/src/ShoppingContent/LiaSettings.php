<?php


namespace Google\Service\ShoppingContent;

class LiaSettings extends \Google\Collection
{
  protected $collection_key = 'countrySettings';
  
  public $accountId;
  protected $countrySettingsType = LiaCountrySettings::class;
  protected $countrySettingsDataType = 'array';
  
  public $kind;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setCountrySettings($countrySettings)
  {
    $this->countrySettings = $countrySettings;
  }
  
  public function getCountrySettings()
  {
    return $this->countrySettings;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
}


class_alias(LiaSettings::class, 'Google_Service_ShoppingContent_LiaSettings');
