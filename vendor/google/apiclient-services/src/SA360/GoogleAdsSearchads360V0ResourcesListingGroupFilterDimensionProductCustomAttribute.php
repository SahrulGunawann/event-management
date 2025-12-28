<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCustomAttribute extends \Google\Model
{
  
  public const INDEX_UNSPECIFIED = 'UNSPECIFIED';
  
  public const INDEX_UNKNOWN = 'UNKNOWN';
  
  public const INDEX_INDEX0 = 'INDEX0';
  
  public const INDEX_INDEX1 = 'INDEX1';
  
  public const INDEX_INDEX2 = 'INDEX2';
  
  public const INDEX_INDEX3 = 'INDEX3';
  
  public const INDEX_INDEX4 = 'INDEX4';
  
  public $index;
  
  public $value;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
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


class_alias(GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCustomAttribute::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesListingGroupFilterDimensionProductCustomAttribute');
