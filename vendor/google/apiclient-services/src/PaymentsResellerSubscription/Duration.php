<?php


namespace Google\Service\PaymentsResellerSubscription;

class Duration extends \Google\Model
{
  
  public const UNIT_UNIT_UNSPECIFIED = 'UNIT_UNSPECIFIED';
  
  public const UNIT_MONTH = 'MONTH';
  
  public const UNIT_DAY = 'DAY';
  
  public const UNIT_HOUR = 'HOUR';
  
  public $count;
  
  public $unit;

  
  public function setCount($count)
  {
    $this->count = $count;
  }
  
  public function getCount()
  {
    return $this->count;
  }
  
  public function setUnit($unit)
  {
    $this->unit = $unit;
  }
  
  public function getUnit()
  {
    return $this->unit;
  }
}


class_alias(Duration::class, 'Google_Service_PaymentsResellerSubscription_Duration');
