<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignGeoTargetTypeSetting extends \Google\Model
{
  
  public const NEGATIVE_GEO_TARGET_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const NEGATIVE_GEO_TARGET_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const NEGATIVE_GEO_TARGET_TYPE_PRESENCE_OR_INTEREST = 'PRESENCE_OR_INTEREST';
  
  public const NEGATIVE_GEO_TARGET_TYPE_PRESENCE = 'PRESENCE';
  
  public const POSITIVE_GEO_TARGET_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const POSITIVE_GEO_TARGET_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const POSITIVE_GEO_TARGET_TYPE_PRESENCE_OR_INTEREST = 'PRESENCE_OR_INTEREST';
  
  public const POSITIVE_GEO_TARGET_TYPE_SEARCH_INTEREST = 'SEARCH_INTEREST';
  
  public const POSITIVE_GEO_TARGET_TYPE_PRESENCE = 'PRESENCE';
  
  public $negativeGeoTargetType;
  
  public $positiveGeoTargetType;

  
  public function setNegativeGeoTargetType($negativeGeoTargetType)
  {
    $this->negativeGeoTargetType = $negativeGeoTargetType;
  }
  
  public function getNegativeGeoTargetType()
  {
    return $this->negativeGeoTargetType;
  }
  
  public function setPositiveGeoTargetType($positiveGeoTargetType)
  {
    $this->positiveGeoTargetType = $positiveGeoTargetType;
  }
  
  public function getPositiveGeoTargetType()
  {
    return $this->positiveGeoTargetType;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesCampaignGeoTargetTypeSetting::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignGeoTargetTypeSetting');
