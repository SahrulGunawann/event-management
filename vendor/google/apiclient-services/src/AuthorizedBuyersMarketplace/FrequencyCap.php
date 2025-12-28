<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class FrequencyCap extends \Google\Model
{
  
  public const TIME_UNIT_TYPE_TIME_UNIT_TYPE_UNSPECIFIED = 'TIME_UNIT_TYPE_UNSPECIFIED';
  
  public const TIME_UNIT_TYPE_MINUTE = 'MINUTE';
  
  public const TIME_UNIT_TYPE_HOUR = 'HOUR';
  
  public const TIME_UNIT_TYPE_DAY = 'DAY';
  
  public const TIME_UNIT_TYPE_WEEK = 'WEEK';
  
  public const TIME_UNIT_TYPE_MONTH = 'MONTH';
  
  public const TIME_UNIT_TYPE_LIFETIME = 'LIFETIME';
  
  public const TIME_UNIT_TYPE_POD = 'POD';
  
  public const TIME_UNIT_TYPE_STREAM = 'STREAM';
  
  public $maxImpressions;
  
  public $timeUnitType;
  
  public $timeUnitsCount;

  
  public function setMaxImpressions($maxImpressions)
  {
    $this->maxImpressions = $maxImpressions;
  }
  
  public function getMaxImpressions()
  {
    return $this->maxImpressions;
  }
  
  public function setTimeUnitType($timeUnitType)
  {
    $this->timeUnitType = $timeUnitType;
  }
  
  public function getTimeUnitType()
  {
    return $this->timeUnitType;
  }
  
  public function setTimeUnitsCount($timeUnitsCount)
  {
    $this->timeUnitsCount = $timeUnitsCount;
  }
  
  public function getTimeUnitsCount()
  {
    return $this->timeUnitsCount;
  }
}


class_alias(FrequencyCap::class, 'Google_Service_AuthorizedBuyersMarketplace_FrequencyCap');
