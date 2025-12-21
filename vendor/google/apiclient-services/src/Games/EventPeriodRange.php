<?php


namespace Google\Service\Games;

class EventPeriodRange extends \Google\Model
{
  
  public $kind;
  
  public $periodEndMillis;
  
  public $periodStartMillis;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPeriodEndMillis($periodEndMillis)
  {
    $this->periodEndMillis = $periodEndMillis;
  }
  
  public function getPeriodEndMillis()
  {
    return $this->periodEndMillis;
  }
  
  public function setPeriodStartMillis($periodStartMillis)
  {
    $this->periodStartMillis = $periodStartMillis;
  }
  
  public function getPeriodStartMillis()
  {
    return $this->periodStartMillis;
  }
}


class_alias(EventPeriodRange::class, 'Google_Service_Games_EventPeriodRange');
