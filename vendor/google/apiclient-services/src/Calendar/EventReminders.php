<?php


namespace Google\Service\Calendar;

class EventReminders extends \Google\Collection
{
  protected $collection_key = 'overrides';
  protected $overridesType = EventReminder::class;
  protected $overridesDataType = 'array';
  
  public $useDefault;

  
  public function setOverrides($overrides)
  {
    $this->overrides = $overrides;
  }
  
  public function getOverrides()
  {
    return $this->overrides;
  }
  
  public function setUseDefault($useDefault)
  {
    $this->useDefault = $useDefault;
  }
  
  public function getUseDefault()
  {
    return $this->useDefault;
  }
}


class_alias(EventReminders::class, 'Google_Service_Calendar_EventReminders');
