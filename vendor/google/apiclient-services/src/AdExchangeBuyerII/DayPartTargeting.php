<?php


namespace Google\Service\AdExchangeBuyerII;

class DayPartTargeting extends \Google\Collection
{
  
  public const TIME_ZONE_TYPE_TIME_ZONE_SOURCE_UNSPECIFIED = 'TIME_ZONE_SOURCE_UNSPECIFIED';
  
  public const TIME_ZONE_TYPE_PUBLISHER = 'PUBLISHER';
  
  public const TIME_ZONE_TYPE_USER = 'USER';
  protected $collection_key = 'dayParts';
  protected $dayPartsType = DayPart::class;
  protected $dayPartsDataType = 'array';
  
  public $timeZoneType;

  
  public function setDayParts($dayParts)
  {
    $this->dayParts = $dayParts;
  }
  
  public function getDayParts()
  {
    return $this->dayParts;
  }
  
  public function setTimeZoneType($timeZoneType)
  {
    $this->timeZoneType = $timeZoneType;
  }
  
  public function getTimeZoneType()
  {
    return $this->timeZoneType;
  }
}


class_alias(DayPartTargeting::class, 'Google_Service_AdExchangeBuyerII_DayPartTargeting');
