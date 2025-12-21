<?php


namespace Google\Service\Games;

class EventRecordRequest extends \Google\Collection
{
  protected $collection_key = 'timePeriods';
  
  public $currentTimeMillis;
  
  public $kind;
  
  public $requestId;
  protected $timePeriodsType = EventPeriodUpdate::class;
  protected $timePeriodsDataType = 'array';

  
  public function setCurrentTimeMillis($currentTimeMillis)
  {
    $this->currentTimeMillis = $currentTimeMillis;
  }
  
  public function getCurrentTimeMillis()
  {
    return $this->currentTimeMillis;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setTimePeriods($timePeriods)
  {
    $this->timePeriods = $timePeriods;
  }
  
  public function getTimePeriods()
  {
    return $this->timePeriods;
  }
}


class_alias(EventRecordRequest::class, 'Google_Service_Games_EventRecordRequest');
