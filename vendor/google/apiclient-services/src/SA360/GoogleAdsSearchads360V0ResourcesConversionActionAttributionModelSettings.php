<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesConversionActionAttributionModelSettings extends \Google\Model
{
  
  public const ATTRIBUTION_MODEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ATTRIBUTION_MODEL_UNKNOWN = 'UNKNOWN';
  
  public const ATTRIBUTION_MODEL_EXTERNAL = 'EXTERNAL';
  
  public const ATTRIBUTION_MODEL_GOOGLE_ADS_LAST_CLICK = 'GOOGLE_ADS_LAST_CLICK';
  
  public const ATTRIBUTION_MODEL_GOOGLE_SEARCH_ATTRIBUTION_FIRST_CLICK = 'GOOGLE_SEARCH_ATTRIBUTION_FIRST_CLICK';
  
  public const ATTRIBUTION_MODEL_GOOGLE_SEARCH_ATTRIBUTION_LINEAR = 'GOOGLE_SEARCH_ATTRIBUTION_LINEAR';
  
  public const ATTRIBUTION_MODEL_GOOGLE_SEARCH_ATTRIBUTION_TIME_DECAY = 'GOOGLE_SEARCH_ATTRIBUTION_TIME_DECAY';
  
  public const ATTRIBUTION_MODEL_GOOGLE_SEARCH_ATTRIBUTION_POSITION_BASED = 'GOOGLE_SEARCH_ATTRIBUTION_POSITION_BASED';
  
  public const ATTRIBUTION_MODEL_GOOGLE_SEARCH_ATTRIBUTION_DATA_DRIVEN = 'GOOGLE_SEARCH_ATTRIBUTION_DATA_DRIVEN';
  
  public const DATA_DRIVEN_MODEL_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const DATA_DRIVEN_MODEL_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const DATA_DRIVEN_MODEL_STATUS_AVAILABLE = 'AVAILABLE';
  
  public const DATA_DRIVEN_MODEL_STATUS_STALE = 'STALE';
  
  public const DATA_DRIVEN_MODEL_STATUS_EXPIRED = 'EXPIRED';
  
  public const DATA_DRIVEN_MODEL_STATUS_NEVER_GENERATED = 'NEVER_GENERATED';
  
  public $attributionModel;
  
  public $dataDrivenModelStatus;

  
  public function setAttributionModel($attributionModel)
  {
    $this->attributionModel = $attributionModel;
  }
  
  public function getAttributionModel()
  {
    return $this->attributionModel;
  }
  
  public function setDataDrivenModelStatus($dataDrivenModelStatus)
  {
    $this->dataDrivenModelStatus = $dataDrivenModelStatus;
  }
  
  public function getDataDrivenModelStatus()
  {
    return $this->dataDrivenModelStatus;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesConversionActionAttributionModelSettings::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesConversionActionAttributionModelSettings');
