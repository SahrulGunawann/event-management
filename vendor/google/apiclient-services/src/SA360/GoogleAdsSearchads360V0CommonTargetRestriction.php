<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonTargetRestriction extends \Google\Model
{
  
  public const TARGETING_DIMENSION_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TARGETING_DIMENSION_UNKNOWN = 'UNKNOWN';
  
  public const TARGETING_DIMENSION_KEYWORD = 'KEYWORD';
  
  public const TARGETING_DIMENSION_AUDIENCE = 'AUDIENCE';
  
  public const TARGETING_DIMENSION_TOPIC = 'TOPIC';
  
  public const TARGETING_DIMENSION_GENDER = 'GENDER';
  
  public const TARGETING_DIMENSION_AGE_RANGE = 'AGE_RANGE';
  
  public const TARGETING_DIMENSION_PLACEMENT = 'PLACEMENT';
  
  public const TARGETING_DIMENSION_PARENTAL_STATUS = 'PARENTAL_STATUS';
  
  public const TARGETING_DIMENSION_INCOME_RANGE = 'INCOME_RANGE';
  
  public $bidOnly;
  
  public $targetingDimension;

  
  public function setBidOnly($bidOnly)
  {
    $this->bidOnly = $bidOnly;
  }
  
  public function getBidOnly()
  {
    return $this->bidOnly;
  }
  
  public function setTargetingDimension($targetingDimension)
  {
    $this->targetingDimension = $targetingDimension;
  }
  
  public function getTargetingDimension()
  {
    return $this->targetingDimension;
  }
}


class_alias(GoogleAdsSearchads360V0CommonTargetRestriction::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonTargetRestriction');
