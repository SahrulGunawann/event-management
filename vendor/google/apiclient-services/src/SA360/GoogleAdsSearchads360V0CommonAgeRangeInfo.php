<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonAgeRangeInfo extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_AGE_RANGE_18_24 = 'AGE_RANGE_18_24';
  
  public const TYPE_AGE_RANGE_25_34 = 'AGE_RANGE_25_34';
  
  public const TYPE_AGE_RANGE_35_44 = 'AGE_RANGE_35_44';
  
  public const TYPE_AGE_RANGE_45_54 = 'AGE_RANGE_45_54';
  
  public const TYPE_AGE_RANGE_55_64 = 'AGE_RANGE_55_64';
  
  public const TYPE_AGE_RANGE_65_UP = 'AGE_RANGE_65_UP';
  
  public const TYPE_AGE_RANGE_UNDETERMINED = 'AGE_RANGE_UNDETERMINED';
  
  public $type;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleAdsSearchads360V0CommonAgeRangeInfo::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonAgeRangeInfo');
