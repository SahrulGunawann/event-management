<?php


namespace Google\Service\ShoppingContent;

class GoogleAnalyticsLink extends \Google\Model
{
  protected $attributionSettingsType = AttributionSettings::class;
  protected $attributionSettingsDataType = '';
  
  public $propertyId;
  
  public $propertyName;

  
  public function setAttributionSettings(AttributionSettings $attributionSettings)
  {
    $this->attributionSettings = $attributionSettings;
  }
  
  public function getAttributionSettings()
  {
    return $this->attributionSettings;
  }
  
  public function setPropertyId($propertyId)
  {
    $this->propertyId = $propertyId;
  }
  
  public function getPropertyId()
  {
    return $this->propertyId;
  }
  
  public function setPropertyName($propertyName)
  {
    $this->propertyName = $propertyName;
  }
  
  public function getPropertyName()
  {
    return $this->propertyName;
  }
}


class_alias(GoogleAnalyticsLink::class, 'Google_Service_ShoppingContent_GoogleAnalyticsLink');
