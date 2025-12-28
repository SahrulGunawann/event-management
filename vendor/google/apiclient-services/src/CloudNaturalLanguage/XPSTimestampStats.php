<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSTimestampStats extends \Google\Model
{
  protected $commonStatsType = XPSCommonStats::class;
  protected $commonStatsDataType = '';
  protected $granularStatsType = XPSTimestampStatsGranularStats::class;
  protected $granularStatsDataType = 'map';
  
  public $medianTimestampNanos;

  
  public function setCommonStats(XPSCommonStats $commonStats)
  {
    $this->commonStats = $commonStats;
  }
  
  public function getCommonStats()
  {
    return $this->commonStats;
  }
  
  public function setGranularStats($granularStats)
  {
    $this->granularStats = $granularStats;
  }
  
  public function getGranularStats()
  {
    return $this->granularStats;
  }
  
  public function setMedianTimestampNanos($medianTimestampNanos)
  {
    $this->medianTimestampNanos = $medianTimestampNanos;
  }
  
  public function getMedianTimestampNanos()
  {
    return $this->medianTimestampNanos;
  }
}


class_alias(XPSTimestampStats::class, 'Google_Service_CloudNaturalLanguage_XPSTimestampStats');
