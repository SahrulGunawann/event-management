<?php


namespace Google\Service\AdExchangeBuyer;

class TargetingValueDayPartTargeting extends \Google\Collection
{
  protected $collection_key = 'dayParts';
  protected $dayPartsType = TargetingValueDayPartTargetingDayPart::class;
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


class_alias(TargetingValueDayPartTargeting::class, 'Google_Service_AdExchangeBuyer_TargetingValueDayPartTargeting');
