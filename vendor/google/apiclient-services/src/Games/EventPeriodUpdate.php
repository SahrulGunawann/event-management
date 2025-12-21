<?php


namespace Google\Service\Games;

class EventPeriodUpdate extends \Google\Collection
{
  protected $collection_key = 'updates';
  
  public $kind;
  protected $timePeriodType = EventPeriodRange::class;
  protected $timePeriodDataType = '';
  protected $updatesType = EventUpdateRequest::class;
  protected $updatesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setTimePeriod(EventPeriodRange $timePeriod)
  {
    $this->timePeriod = $timePeriod;
  }
  
  public function getTimePeriod()
  {
    return $this->timePeriod;
  }
  
  public function setUpdates($updates)
  {
    $this->updates = $updates;
  }
  
  public function getUpdates()
  {
    return $this->updates;
  }
}


class_alias(EventPeriodUpdate::class, 'Google_Service_Games_EventPeriodUpdate');
