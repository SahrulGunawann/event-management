<?php


namespace Google\Service\ShoppingContent;

class MerchantCenterDestination extends \Google\Model
{
  protected $attributionSettingsType = AttributionSettings::class;
  protected $attributionSettingsDataType = '';
  
  public $currencyCode;
  
  public $destinationId;
  
  public $displayName;

  
  public function setAttributionSettings(AttributionSettings $attributionSettings)
  {
    $this->attributionSettings = $attributionSettings;
  }
  
  public function getAttributionSettings()
  {
    return $this->attributionSettings;
  }
  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setDestinationId($destinationId)
  {
    $this->destinationId = $destinationId;
  }
  
  public function getDestinationId()
  {
    return $this->destinationId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
}


class_alias(MerchantCenterDestination::class, 'Google_Service_ShoppingContent_MerchantCenterDestination');
