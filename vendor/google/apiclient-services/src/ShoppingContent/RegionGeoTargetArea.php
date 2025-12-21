<?php


namespace Google\Service\ShoppingContent;

class RegionGeoTargetArea extends \Google\Collection
{
  protected $collection_key = 'geotargetCriteriaIds';
  
  public $geotargetCriteriaIds;

  
  public function setGeotargetCriteriaIds($geotargetCriteriaIds)
  {
    $this->geotargetCriteriaIds = $geotargetCriteriaIds;
  }
  
  public function getGeotargetCriteriaIds()
  {
    return $this->geotargetCriteriaIds;
  }
}


class_alias(RegionGeoTargetArea::class, 'Google_Service_ShoppingContent_RegionGeoTargetArea');
