<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class MarketplaceTargeting extends \Google\Collection
{
  protected $collection_key = 'excludedSensitiveCategoryIds';
  protected $daypartTargetingType = DayPartTargeting::class;
  protected $daypartTargetingDataType = '';
  
  public $excludedSensitiveCategoryIds;
  protected $geoTargetingType = CriteriaTargeting::class;
  protected $geoTargetingDataType = '';
  protected $inventorySizeTargetingType = InventorySizeTargeting::class;
  protected $inventorySizeTargetingDataType = '';
  protected $inventoryTypeTargetingType = InventoryTypeTargeting::class;
  protected $inventoryTypeTargetingDataType = '';
  protected $placementTargetingType = PlacementTargeting::class;
  protected $placementTargetingDataType = '';
  protected $technologyTargetingType = TechnologyTargeting::class;
  protected $technologyTargetingDataType = '';
  protected $userListTargetingType = CriteriaTargeting::class;
  protected $userListTargetingDataType = '';
  protected $verticalTargetingType = CriteriaTargeting::class;
  protected $verticalTargetingDataType = '';
  protected $videoTargetingType = VideoTargeting::class;
  protected $videoTargetingDataType = '';

  
  public function setDaypartTargeting(DayPartTargeting $daypartTargeting)
  {
    $this->daypartTargeting = $daypartTargeting;
  }
  
  public function getDaypartTargeting()
  {
    return $this->daypartTargeting;
  }
  
  public function setExcludedSensitiveCategoryIds($excludedSensitiveCategoryIds)
  {
    $this->excludedSensitiveCategoryIds = $excludedSensitiveCategoryIds;
  }
  
  public function getExcludedSensitiveCategoryIds()
  {
    return $this->excludedSensitiveCategoryIds;
  }
  
  public function setGeoTargeting(CriteriaTargeting $geoTargeting)
  {
    $this->geoTargeting = $geoTargeting;
  }
  
  public function getGeoTargeting()
  {
    return $this->geoTargeting;
  }
  
  public function setInventorySizeTargeting(InventorySizeTargeting $inventorySizeTargeting)
  {
    $this->inventorySizeTargeting = $inventorySizeTargeting;
  }
  
  public function getInventorySizeTargeting()
  {
    return $this->inventorySizeTargeting;
  }
  
  public function setInventoryTypeTargeting(InventoryTypeTargeting $inventoryTypeTargeting)
  {
    $this->inventoryTypeTargeting = $inventoryTypeTargeting;
  }
  
  public function getInventoryTypeTargeting()
  {
    return $this->inventoryTypeTargeting;
  }
  
  public function setPlacementTargeting(PlacementTargeting $placementTargeting)
  {
    $this->placementTargeting = $placementTargeting;
  }
  
  public function getPlacementTargeting()
  {
    return $this->placementTargeting;
  }
  
  public function setTechnologyTargeting(TechnologyTargeting $technologyTargeting)
  {
    $this->technologyTargeting = $technologyTargeting;
  }
  
  public function getTechnologyTargeting()
  {
    return $this->technologyTargeting;
  }
  
  public function setUserListTargeting(CriteriaTargeting $userListTargeting)
  {
    $this->userListTargeting = $userListTargeting;
  }
  
  public function getUserListTargeting()
  {
    return $this->userListTargeting;
  }
  
  public function setVerticalTargeting(CriteriaTargeting $verticalTargeting)
  {
    $this->verticalTargeting = $verticalTargeting;
  }
  
  public function getVerticalTargeting()
  {
    return $this->verticalTargeting;
  }
  
  public function setVideoTargeting(VideoTargeting $videoTargeting)
  {
    $this->videoTargeting = $videoTargeting;
  }
  
  public function getVideoTargeting()
  {
    return $this->videoTargeting;
  }
}


class_alias(MarketplaceTargeting::class, 'Google_Service_AuthorizedBuyersMarketplace_MarketplaceTargeting');
