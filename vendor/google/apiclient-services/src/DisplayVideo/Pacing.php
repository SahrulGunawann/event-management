<?php


namespace Google\Service\DisplayVideo;

class Pacing extends \Google\Model
{
  
  public const PACING_PERIOD_PACING_PERIOD_UNSPECIFIED = 'PACING_PERIOD_UNSPECIFIED';
  
  public const PACING_PERIOD_PACING_PERIOD_DAILY = 'PACING_PERIOD_DAILY';
  
  public const PACING_PERIOD_PACING_PERIOD_FLIGHT = 'PACING_PERIOD_FLIGHT';
  
  public const PACING_TYPE_PACING_TYPE_UNSPECIFIED = 'PACING_TYPE_UNSPECIFIED';
  
  public const PACING_TYPE_PACING_TYPE_AHEAD = 'PACING_TYPE_AHEAD';
  
  public const PACING_TYPE_PACING_TYPE_ASAP = 'PACING_TYPE_ASAP';
  
  public const PACING_TYPE_PACING_TYPE_EVEN = 'PACING_TYPE_EVEN';
  
  public $dailyMaxImpressions;
  
  public $dailyMaxMicros;
  
  public $pacingPeriod;
  
  public $pacingType;

  
  public function setDailyMaxImpressions($dailyMaxImpressions)
  {
    $this->dailyMaxImpressions = $dailyMaxImpressions;
  }
  
  public function getDailyMaxImpressions()
  {
    return $this->dailyMaxImpressions;
  }
  
  public function setDailyMaxMicros($dailyMaxMicros)
  {
    $this->dailyMaxMicros = $dailyMaxMicros;
  }
  
  public function getDailyMaxMicros()
  {
    return $this->dailyMaxMicros;
  }
  
  public function setPacingPeriod($pacingPeriod)
  {
    $this->pacingPeriod = $pacingPeriod;
  }
  
  public function getPacingPeriod()
  {
    return $this->pacingPeriod;
  }
  
  public function setPacingType($pacingType)
  {
    $this->pacingType = $pacingType;
  }
  
  public function getPacingType()
  {
    return $this->pacingType;
  }
}


class_alias(Pacing::class, 'Google_Service_DisplayVideo_Pacing');
