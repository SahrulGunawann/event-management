<?php


namespace Google\Service\AdExchangeBuyerII;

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
  
  public $numTimeUnits;
  
  public $timeUnitType;

  
  public function setMaxImpressions($maxImpressions)
  {
    $this->maxImpressions = $maxImpressions;
  }
  
  public function getMaxImpressions()
  {
    return $this->maxImpressions;
  }
  
  public function setNumTimeUnits($numTimeUnits)
  {
    $this->numTimeUnits = $numTimeUnits;
  }
  
  public function getNumTimeUnits()
  {
    return $this->numTimeUnits;
  }
  
  public function setTimeUnitType($timeUnitType)
  {
    $this->timeUnitType = $timeUnitType;
  }
  
  public function getTimeUnitType()
  {
    return $this->timeUnitType;
  }
}


class_alias(FrequencyCap::class, 'Google_Service_AdExchangeBuyerII_FrequencyCap');
