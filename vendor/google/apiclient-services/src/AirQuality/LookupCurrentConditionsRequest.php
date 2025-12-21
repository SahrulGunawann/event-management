<?php


namespace Google\Service\AirQuality;

class LookupCurrentConditionsRequest extends \Google\Collection
{
  
  public const UAQI_COLOR_PALETTE_COLOR_PALETTE_UNSPECIFIED = 'COLOR_PALETTE_UNSPECIFIED';
  
  public const UAQI_COLOR_PALETTE_RED_GREEN = 'RED_GREEN';
  
  public const UAQI_COLOR_PALETTE_INDIGO_PERSIAN_DARK = 'INDIGO_PERSIAN_DARK';
  
  public const UAQI_COLOR_PALETTE_INDIGO_PERSIAN_LIGHT = 'INDIGO_PERSIAN_LIGHT';
  protected $collection_key = 'extraComputations';
  protected $customLocalAqisType = CustomLocalAqi::class;
  protected $customLocalAqisDataType = 'array';
  
  public $extraComputations;
  
  public $languageCode;
  protected $locationType = LatLng::class;
  protected $locationDataType = '';
  
  public $uaqiColorPalette;
  
  public $universalAqi;

  
  public function setCustomLocalAqis($customLocalAqis)
  {
    $this->customLocalAqis = $customLocalAqis;
  }
  
  public function getCustomLocalAqis()
  {
    return $this->customLocalAqis;
  }
  
  public function setExtraComputations($extraComputations)
  {
    $this->extraComputations = $extraComputations;
  }
  
  public function getExtraComputations()
  {
    return $this->extraComputations;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLocation(LatLng $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setUaqiColorPalette($uaqiColorPalette)
  {
    $this->uaqiColorPalette = $uaqiColorPalette;
  }
  
  public function getUaqiColorPalette()
  {
    return $this->uaqiColorPalette;
  }
  
  public function setUniversalAqi($universalAqi)
  {
    $this->universalAqi = $universalAqi;
  }
  
  public function getUniversalAqi()
  {
    return $this->universalAqi;
  }
}


class_alias(LookupCurrentConditionsRequest::class, 'Google_Service_AirQuality_LookupCurrentConditionsRequest');
