<?php


namespace Google\Service\MyBusinessLodging;

class Property extends \Google\Model
{
  
  public const BUILT_YEAR_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const BUILT_YEAR_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const BUILT_YEAR_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const BUILT_YEAR_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const FLOORS_COUNT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const FLOORS_COUNT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const FLOORS_COUNT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const FLOORS_COUNT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const LAST_RENOVATED_YEAR_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const LAST_RENOVATED_YEAR_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const LAST_RENOVATED_YEAR_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const LAST_RENOVATED_YEAR_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public const ROOMS_COUNT_EXCEPTION_EXCEPTION_UNSPECIFIED = 'EXCEPTION_UNSPECIFIED';
  
  public const ROOMS_COUNT_EXCEPTION_UNDER_CONSTRUCTION = 'UNDER_CONSTRUCTION';
  
  public const ROOMS_COUNT_EXCEPTION_DEPENDENT_ON_SEASON = 'DEPENDENT_ON_SEASON';
  
  public const ROOMS_COUNT_EXCEPTION_DEPENDENT_ON_DAY_OF_WEEK = 'DEPENDENT_ON_DAY_OF_WEEK';
  
  public $builtYear;
  
  public $builtYearException;
  
  public $floorsCount;
  
  public $floorsCountException;
  
  public $lastRenovatedYear;
  
  public $lastRenovatedYearException;
  
  public $roomsCount;
  
  public $roomsCountException;

  
  public function setBuiltYear($builtYear)
  {
    $this->builtYear = $builtYear;
  }
  
  public function getBuiltYear()
  {
    return $this->builtYear;
  }
  
  public function setBuiltYearException($builtYearException)
  {
    $this->builtYearException = $builtYearException;
  }
  
  public function getBuiltYearException()
  {
    return $this->builtYearException;
  }
  
  public function setFloorsCount($floorsCount)
  {
    $this->floorsCount = $floorsCount;
  }
  
  public function getFloorsCount()
  {
    return $this->floorsCount;
  }
  
  public function setFloorsCountException($floorsCountException)
  {
    $this->floorsCountException = $floorsCountException;
  }
  
  public function getFloorsCountException()
  {
    return $this->floorsCountException;
  }
  
  public function setLastRenovatedYear($lastRenovatedYear)
  {
    $this->lastRenovatedYear = $lastRenovatedYear;
  }
  
  public function getLastRenovatedYear()
  {
    return $this->lastRenovatedYear;
  }
  
  public function setLastRenovatedYearException($lastRenovatedYearException)
  {
    $this->lastRenovatedYearException = $lastRenovatedYearException;
  }
  
  public function getLastRenovatedYearException()
  {
    return $this->lastRenovatedYearException;
  }
  
  public function setRoomsCount($roomsCount)
  {
    $this->roomsCount = $roomsCount;
  }
  
  public function getRoomsCount()
  {
    return $this->roomsCount;
  }
  
  public function setRoomsCountException($roomsCountException)
  {
    $this->roomsCountException = $roomsCountException;
  }
  
  public function getRoomsCountException()
  {
    return $this->roomsCountException;
  }
}


class_alias(Property::class, 'Google_Service_MyBusinessLodging_Property');
