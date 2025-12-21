<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductBiddingCategory extends \Google\Model
{
  
  public const LEVEL_UNSPECIFIED = 'UNSPECIFIED';
  
  public const LEVEL_UNKNOWN = 'UNKNOWN';
  
  public const LEVEL_LEVEL1 = 'LEVEL1';
  
  public const LEVEL_LEVEL2 = 'LEVEL2';
  
  public const LEVEL_LEVEL3 = 'LEVEL3';
  
  public const LEVEL_LEVEL4 = 'LEVEL4';
  
  public const LEVEL_LEVEL5 = 'LEVEL5';
  
  public $id;
  
  public $level;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLevel($level)
  {
    $this->level = $level;
  }
  
  public function getLevel()
  {
    return $this->level;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductBiddingCategory::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductBiddingCategory');
