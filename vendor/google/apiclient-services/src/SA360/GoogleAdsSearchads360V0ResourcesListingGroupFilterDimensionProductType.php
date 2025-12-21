<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductType extends \Google\Model
{
  
  public const LEVEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const LEVEL_UNKNOWN = 'UNKNOWN';
  
  public const LEVEL_LEVEL1 = 'LEVEL1';
  
  public const LEVEL_LEVEL2 = 'LEVEL2';
  
  public const LEVEL_LEVEL3 = 'LEVEL3';
  
  public const LEVEL_LEVEL4 = 'LEVEL4';
  
  public const LEVEL_LEVEL5 = 'LEVEL5';
  
  public $level;
  
  public $value;

  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductType::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductType');
