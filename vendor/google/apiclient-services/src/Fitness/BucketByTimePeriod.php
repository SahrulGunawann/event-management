<?php


namespace Google\Service\Fitness;

class BucketByTimePeriod extends \Google\Model
{
  public const TYPE_day = 'day';
  public const TYPE_week = 'week';
  public const TYPE_month = 'month';
  
  public $timeZoneId;
  
  public $type;
  
  public $value;

  
  public function setTimeZoneId($timeZoneId)
  {
    $this->timeZoneId = $timeZoneId;
  }
  
  public function getTimeZoneId()
  {
    return $this->timeZoneId;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(BucketByTimePeriod::class, 'Google_Service_Fitness_BucketByTimePeriod');
