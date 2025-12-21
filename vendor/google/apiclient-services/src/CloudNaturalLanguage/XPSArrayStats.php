<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSArrayStats extends \Google\Model
{
  protected $commonStatsType = XPSCommonStats::class;
  protected $commonStatsDataType = '';
  protected $memberStatsType = XPSDataStats::class;
  protected $memberStatsDataType = '';

  
  public function setCommonStats(XPSCommonStats $commonStats)
  {
    $this->commonStats = $commonStats;
  }
  
  public function getCommonStats()
  {
    return $this->commonStats;
  }
  
  public function setMemberStats(XPSDataStats $memberStats)
  {
    $this->memberStats = $memberStats;
  }
  
  public function getMemberStats()
  {
    return $this->memberStats;
  }
}


class_alias(XPSArrayStats::class, 'Google_Service_CloudNaturalLanguage_XPSArrayStats');
