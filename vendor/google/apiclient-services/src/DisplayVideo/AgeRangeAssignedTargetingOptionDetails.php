<?php


namespace Google\Service\DisplayVideo;

class AgeRangeAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const AGE_RANGE_AGE_RANGE_UNSPECIFIED = 'AGE_RANGE_UNSPECIFIED';
  
  public const AGE_RANGE_AGE_RANGE_18_24 = 'AGE_RANGE_18_24';
  
  public const AGE_RANGE_AGE_RANGE_25_34 = 'AGE_RANGE_25_34';
  
  public const AGE_RANGE_AGE_RANGE_35_44 = 'AGE_RANGE_35_44';
  
  public const AGE_RANGE_AGE_RANGE_45_54 = 'AGE_RANGE_45_54';
  
  public const AGE_RANGE_AGE_RANGE_55_64 = 'AGE_RANGE_55_64';
  
  public const AGE_RANGE_AGE_RANGE_65_PLUS = 'AGE_RANGE_65_PLUS';
  
  public const AGE_RANGE_AGE_RANGE_UNKNOWN = 'AGE_RANGE_UNKNOWN';
  
  public const AGE_RANGE_AGE_RANGE_18_20 = 'AGE_RANGE_18_20';
  
  public const AGE_RANGE_AGE_RANGE_21_24 = 'AGE_RANGE_21_24';
  
  public const AGE_RANGE_AGE_RANGE_25_29 = 'AGE_RANGE_25_29';
  
  public const AGE_RANGE_AGE_RANGE_30_34 = 'AGE_RANGE_30_34';
  
  public const AGE_RANGE_AGE_RANGE_35_39 = 'AGE_RANGE_35_39';
  
  public const AGE_RANGE_AGE_RANGE_40_44 = 'AGE_RANGE_40_44';
  
  public const AGE_RANGE_AGE_RANGE_45_49 = 'AGE_RANGE_45_49';
  
  public const AGE_RANGE_AGE_RANGE_50_54 = 'AGE_RANGE_50_54';
  
  public const AGE_RANGE_AGE_RANGE_55_59 = 'AGE_RANGE_55_59';
  
  public const AGE_RANGE_AGE_RANGE_60_64 = 'AGE_RANGE_60_64';
  
  public $ageRange;

  
  public function setAgeRange($ageRange)
  {
    $this->ageRange = $ageRange;
  }
  
  public function getAgeRange()
  {
    return $this->ageRange;
  }
}


class_alias(AgeRangeAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_AgeRangeAssignedTargetingOptionDetails');
