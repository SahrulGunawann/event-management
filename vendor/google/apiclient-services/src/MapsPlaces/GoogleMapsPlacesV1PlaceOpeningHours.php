<?php


namespace Google\Service\MapsPlaces;

class GoogleMapsPlacesV1PlaceOpeningHours extends \Google\Collection
{
  
  public const SECONDARY_HOURS_TYPE_SECONDARY_HOURS_TYPE_UNSPECIFIED = 'SECONDARY_HOURS_TYPE_UNSPECIFIED';
  
  public const SECONDARY_HOURS_TYPE_DRIVE_THROUGH = 'DRIVE_THROUGH';
  
  public const SECONDARY_HOURS_TYPE_HAPPY_HOUR = 'HAPPY_HOUR';
  
  public const SECONDARY_HOURS_TYPE_DELIVERY = 'DELIVERY';
  
  public const SECONDARY_HOURS_TYPE_TAKEOUT = 'TAKEOUT';
  
  public const SECONDARY_HOURS_TYPE_KITCHEN = 'KITCHEN';
  
  public const SECONDARY_HOURS_TYPE_BREAKFAST = 'BREAKFAST';
  
  public const SECONDARY_HOURS_TYPE_LUNCH = 'LUNCH';
  
  public const SECONDARY_HOURS_TYPE_DINNER = 'DINNER';
  
  public const SECONDARY_HOURS_TYPE_BRUNCH = 'BRUNCH';
  
  public const SECONDARY_HOURS_TYPE_PICKUP = 'PICKUP';
  
  public const SECONDARY_HOURS_TYPE_ACCESS = 'ACCESS';
  
  public const SECONDARY_HOURS_TYPE_SENIOR_HOURS = 'SENIOR_HOURS';
  
  public const SECONDARY_HOURS_TYPE_ONLINE_SERVICE_HOURS = 'ONLINE_SERVICE_HOURS';
  protected $collection_key = 'weekdayDescriptions';
  
  public $nextCloseTime;
  
  public $nextOpenTime;
  
  public $openNow;
  protected $periodsType = GoogleMapsPlacesV1PlaceOpeningHoursPeriod::class;
  protected $periodsDataType = 'array';
  
  public $secondaryHoursType;
  protected $specialDaysType = GoogleMapsPlacesV1PlaceOpeningHoursSpecialDay::class;
  protected $specialDaysDataType = 'array';
  
  public $weekdayDescriptions;

  
  public function setNextCloseTime($nextCloseTime)
  {
    $this->nextCloseTime = $nextCloseTime;
  }
  
  public function getNextCloseTime()
  {
    return $this->nextCloseTime;
  }
  
  public function setNextOpenTime($nextOpenTime)
  {
    $this->nextOpenTime = $nextOpenTime;
  }
  
  public function getNextOpenTime()
  {
    return $this->nextOpenTime;
  }
  
  public function setOpenNow($openNow)
  {
    $this->openNow = $openNow;
  }
  
  public function getOpenNow()
  {
    return $this->openNow;
  }
  
  public function setPeriods($periods)
  {
    $this->periods = $periods;
  }
  
  public function getPeriods()
  {
    return $this->periods;
  }
  
  public function setSecondaryHoursType($secondaryHoursType)
  {
    $this->secondaryHoursType = $secondaryHoursType;
  }
  
  public function getSecondaryHoursType()
  {
    return $this->secondaryHoursType;
  }
  
  public function setSpecialDays($specialDays)
  {
    $this->specialDays = $specialDays;
  }
  
  public function getSpecialDays()
  {
    return $this->specialDays;
  }
  
  public function setWeekdayDescriptions($weekdayDescriptions)
  {
    $this->weekdayDescriptions = $weekdayDescriptions;
  }
  
  public function getWeekdayDescriptions()
  {
    return $this->weekdayDescriptions;
  }
}


class_alias(GoogleMapsPlacesV1PlaceOpeningHours::class, 'Google_Service_MapsPlaces_GoogleMapsPlacesV1PlaceOpeningHours');
