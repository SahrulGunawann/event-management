<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCondition extends \Google\Model
{
  
  public const CONDITION_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CONDITION_UNKNOWN = 'UNKNOWN';
  
  public const CONDITION_NEW = 'NEW';
  
  public const CONDITION_REFURBISHED = 'REFURBISHED';
  
  public const CONDITION_USED = 'USED';
  
  public $condition;

  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCondition::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCondition');
