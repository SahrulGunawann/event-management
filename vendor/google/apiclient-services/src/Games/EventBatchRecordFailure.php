<?php


namespace Google\Service\Games;

class EventBatchRecordFailure extends \Google\Model
{
  
  public const FAILURE_CAUSE_TOO_LARGE = 'TOO_LARGE';
  
  public const FAILURE_CAUSE_TIME_PERIOD_EXPIRED = 'TIME_PERIOD_EXPIRED';
  
  public const FAILURE_CAUSE_TIME_PERIOD_SHORT = 'TIME_PERIOD_SHORT';
  
  public const FAILURE_CAUSE_TIME_PERIOD_LONG = 'TIME_PERIOD_LONG';
  
  public const FAILURE_CAUSE_ALREADY_UPDATED = 'ALREADY_UPDATED';
  
  public const FAILURE_CAUSE_RECORD_RATE_HIGH = 'RECORD_RATE_HIGH';
  
  public $failureCause;
  
  public $kind;
  protected $rangeType = EventPeriodRange::class;
  protected $rangeDataType = '';

  
  public function setFailureCause($failureCause)
  {
    $this->failureCause = $failureCause;
  }
  
  public function getFailureCause()
  {
    return $this->failureCause;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRange(EventPeriodRange $range)
  {
    $this->range = $range;
  }
  
  public function getRange()
  {
    return $this->range;
  }
}


class_alias(EventBatchRecordFailure::class, 'Google_Service_Games_EventBatchRecordFailure');
