<?php


namespace Google\Service\ShoppingContent;

class AttributionSettings extends \Google\Collection
{
  public const ATTRIBUTION_MODEL_ATTRIBUTION_MODEL_UNSPECIFIED = 'ATTRIBUTION_MODEL_UNSPECIFIED';
  
  public const ATTRIBUTION_MODEL_CROSS_CHANNEL_LAST_CLICK = 'CROSS_CHANNEL_LAST_CLICK';
  
  public const ATTRIBUTION_MODEL_ADS_PREFERRED_LAST_CLICK = 'ADS_PREFERRED_LAST_CLICK';
  
  public const ATTRIBUTION_MODEL_CROSS_CHANNEL_DATA_DRIVEN = 'CROSS_CHANNEL_DATA_DRIVEN';
  
  public const ATTRIBUTION_MODEL_CROSS_CHANNEL_FIRST_CLICK = 'CROSS_CHANNEL_FIRST_CLICK';
  
  public const ATTRIBUTION_MODEL_CROSS_CHANNEL_LINEAR = 'CROSS_CHANNEL_LINEAR';
  
  public const ATTRIBUTION_MODEL_CROSS_CHANNEL_POSITION_BASED = 'CROSS_CHANNEL_POSITION_BASED';
  
  public const ATTRIBUTION_MODEL_CROSS_CHANNEL_TIME_DECAY = 'CROSS_CHANNEL_TIME_DECAY';
  protected $collection_key = 'conversionType';
  
  public $attributionLookbackWindowInDays;
  
  public $attributionModel;
  protected $conversionTypeType = AttributionSettingsConversionType::class;
  protected $conversionTypeDataType = 'array';

  
  public function setAttributionLookbackWindowInDays($attributionLookbackWindowInDays)
  {
    $this->attributionLookbackWindowInDays = $attributionLookbackWindowInDays;
  }
  
  public function getAttributionLookbackWindowInDays()
  {
    return $this->attributionLookbackWindowInDays;
  }
  
  public function setAttributionModel($attributionModel)
  {
    $this->attributionModel = $attributionModel;
  }
  
  public function getAttributionModel()
  {
    return $this->attributionModel;
  }
  
  public function setConversionType($conversionType)
  {
    $this->conversionType = $conversionType;
  }
  
  public function getConversionType()
  {
    return $this->conversionType;
  }
}


class_alias(AttributionSettings::class, 'Google_Service_ShoppingContent_AttributionSettings');
