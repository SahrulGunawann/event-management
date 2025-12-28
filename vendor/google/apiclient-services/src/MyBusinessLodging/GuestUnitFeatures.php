<?php


namespace Google\Service\MyBusinessLodging;

class GuestUnitFeatures extends \Google\Model
{
  
  public const BUNGALOW_OR_VILLA_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BUNGALOW_OR_VILLA_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BUNGALOW_OR_VILLA_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BUNGALOW_OR_VILLA_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const CONNECTING_UNIT_AVAILABLE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const CONNECTING_UNIT_AVAILABLE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const CONNECTING_UNIT_AVAILABLE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const CONNECTING_UNIT_AVAILABLE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const EXECUTIVE_FLOOR_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const EXECUTIVE_FLOOR_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const EXECUTIVE_FLOOR_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const EXECUTIVE_FLOOR_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const MAX_ADULT_OCCUPANTS_COUNT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const MAX_ADULT_OCCUPANTS_COUNT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const MAX_ADULT_OCCUPANTS_COUNT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const MAX_ADULT_OCCUPANTS_COUNT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const MAX_CHILD_OCCUPANTS_COUNT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const MAX_CHILD_OCCUPANTS_COUNT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const MAX_CHILD_OCCUPANTS_COUNT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const MAX_CHILD_OCCUPANTS_COUNT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const MAX_OCCUPANTS_COUNT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const MAX_OCCUPANTS_COUNT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const MAX_OCCUPANTS_COUNT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const MAX_OCCUPANTS_COUNT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const PRIVATE_HOME_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const PRIVATE_HOME_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const PRIVATE_HOME_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const PRIVATE_HOME_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const SUITE_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const SUITE_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const SUITE_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const SUITE_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const TIER_UNIT_TIER_UNSPECIFIED = 'UNIT_TIER_UNSPECIFIED';
  
  public const TIER_STANDARD_UNIT = 'STANDARD_UNIT';
  
  public const TIER_DELUXE_UNIT = 'DELUXE_UNIT';
  
  public const TIER_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const TIER_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const TIER_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const TIER_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $bungalowOrVilla;
  
  public $bungalowOrVillaException;
  
  public $connectingUnitAvailable;
  
  public $connectingUnitAvailableException;
  
  public $executiveFloor;
  
  public $executiveFloorException;
  
  public $maxAdultOccupantsCount;
  
  public $maxAdultOccupantsCountException;
  
  public $maxChildOccupantsCount;
  
  public $maxChildOccupantsCountException;
  
  public $maxOccupantsCount;
  
  public $maxOccupantsCountException;
  
  public $privateHome;
  
  public $privateHomeException;
  
  public $suite;
  
  public $suiteException;
  
  public $tier;
  
  public $tierException;
  protected $totalLivingAreasType = LivingArea::class;
  protected $totalLivingAreasDataType = '';
  protected $viewsType = ViewsFromUnit::class;
  protected $viewsDataType = '';

  
  public function setBungalowOrVilla($bungalowOrVilla)
  {
    $this->bungalowOrVilla = $bungalowOrVilla;
  }
  
  public function getBungalowOrVilla()
  {
    return $this->bungalowOrVilla;
  }
  
  public function setBungalowOrVillaException($bungalowOrVillaException)
  {
    $this->bungalowOrVillaException = $bungalowOrVillaException;
  }
  
  public function getBungalowOrVillaException()
  {
    return $this->bungalowOrVillaException;
  }
  
  public function setConnectingUnitAvailable($connectingUnitAvailable)
  {
    $this->connectingUnitAvailable = $connectingUnitAvailable;
  }
  
  public function getConnectingUnitAvailable()
  {
    return $this->connectingUnitAvailable;
  }
  
  public function setConnectingUnitAvailableException($connectingUnitAvailableException)
  {
    $this->connectingUnitAvailableException = $connectingUnitAvailableException;
  }
  
  public function getConnectingUnitAvailableException()
  {
    return $this->connectingUnitAvailableException;
  }
  
  public function setExecutiveFloor($executiveFloor)
  {
    $this->executiveFloor = $executiveFloor;
  }
  
  public function getExecutiveFloor()
  {
    return $this->executiveFloor;
  }
  
  public function setExecutiveFloorException($executiveFloorException)
  {
    $this->executiveFloorException = $executiveFloorException;
  }
  
  public function getExecutiveFloorException()
  {
    return $this->executiveFloorException;
  }
  
  public function setMaxAdultOccupantsCount($maxAdultOccupantsCount)
  {
    $this->maxAdultOccupantsCount = $maxAdultOccupantsCount;
  }
  
  public function getMaxAdultOccupantsCount()
  {
    return $this->maxAdultOccupantsCount;
  }
  
  public function setMaxAdultOccupantsCountException($maxAdultOccupantsCountException)
  {
    $this->maxAdultOccupantsCountException = $maxAdultOccupantsCountException;
  }
  
  public function getMaxAdultOccupantsCountException()
  {
    return $this->maxAdultOccupantsCountException;
  }
  
  public function setMaxChildOccupantsCount($maxChildOccupantsCount)
  {
    $this->maxChildOccupantsCount = $maxChildOccupantsCount;
  }
  
  public function getMaxChildOccupantsCount()
  {
    return $this->maxChildOccupantsCount;
  }
  
  public function setMaxChildOccupantsCountException($maxChildOccupantsCountException)
  {
    $this->maxChildOccupantsCountException = $maxChildOccupantsCountException;
  }
  
  public function getMaxChildOccupantsCountException()
  {
    return $this->maxChildOccupantsCountException;
  }
  
  public function setMaxOccupantsCount($maxOccupantsCount)
  {
    $this->maxOccupantsCount = $maxOccupantsCount;
  }
  
  public function getMaxOccupantsCount()
  {
    return $this->maxOccupantsCount;
  }
  
  public function setMaxOccupantsCountException($maxOccupantsCountException)
  {
    $this->maxOccupantsCountException = $maxOccupantsCountException;
  }
  
  public function getMaxOccupantsCountException()
  {
    return $this->maxOccupantsCountException;
  }
  
  public function setPrivateHome($privateHome)
  {
    $this->privateHome = $privateHome;
  }
  
  public function getPrivateHome()
  {
    return $this->privateHome;
  }
  
  public function setPrivateHomeException($privateHomeException)
  {
    $this->privateHomeException = $privateHomeException;
  }
  
  public function getPrivateHomeException()
  {
    return $this->privateHomeException;
  }
  
  public function setSuite($suite)
  {
    $this->suite = $suite;
  }
  
  public function getSuite()
  {
    return $this->suite;
  }
  
  public function setSuiteException($suiteException)
  {
    $this->suiteException = $suiteException;
  }
  
  public function getSuiteException()
  {
    return $this->suiteException;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
  
  public function setTierException($tierException)
  {
    $this->tierException = $tierException;
  }
  
  public function getTierException()
  {
    return $this->tierException;
  }
  
  public function setTotalLivingAreas(LivingArea $totalLivingAreas)
  {
    $this->totalLivingAreas = $totalLivingAreas;
  }
  
  public function getTotalLivingAreas()
  {
    return $this->totalLivingAreas;
  }
  
  public function setViews(ViewsFromUnit $views)
  {
    $this->views = $views;
  }
  
  public function getViews()
  {
    return $this->views;
  }
}


class_alias(GuestUnitFeatures::class, 'Google_Service_MyBusinessLodging_GuestUnitFeatures');
