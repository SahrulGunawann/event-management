<?php


namespace Google\Service\YouTube;

class CuepointSchedule extends \Google\Model
{
  public const SCHEDULE_STRATEGY_scheduleStrategyUnspecified = 'scheduleStrategyUnspecified';
  
  public const SCHEDULE_STRATEGY_concurrent = 'concurrent';
  
  public const SCHEDULE_STRATEGY_nonConcurrent = 'nonConcurrent';
  
  public $enabled;
  
  public $pauseAdsUntil;
  
  public $repeatIntervalSecs;
  
  public $scheduleStrategy;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setPauseAdsUntil($pauseAdsUntil)
  {
    $this->pauseAdsUntil = $pauseAdsUntil;
  }
  
  public function getPauseAdsUntil()
  {
    return $this->pauseAdsUntil;
  }
  
  public function setRepeatIntervalSecs($repeatIntervalSecs)
  {
    $this->repeatIntervalSecs = $repeatIntervalSecs;
  }
  
  public function getRepeatIntervalSecs()
  {
    return $this->repeatIntervalSecs;
  }
  
  public function setScheduleStrategy($scheduleStrategy)
  {
    $this->scheduleStrategy = $scheduleStrategy;
  }
  
  public function getScheduleStrategy()
  {
    return $this->scheduleStrategy;
  }
}


class_alias(CuepointSchedule::class, 'Google_Service_YouTube_CuepointSchedule');
