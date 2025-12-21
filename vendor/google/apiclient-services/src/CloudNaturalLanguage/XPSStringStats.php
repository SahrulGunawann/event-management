<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSStringStats extends \Google\Collection
{
  protected $collection_key = 'topUnigramStats';
  protected $commonStatsType = XPSCommonStats::class;
  protected $commonStatsDataType = '';
  protected $topUnigramStatsType = XPSStringStatsUnigramStats::class;
  protected $topUnigramStatsDataType = 'array';

  
  public function setCommonStats(XPSCommonStats $commonStats)
  {
    $this->commonStats = $commonStats;
  }
  
  public function getCommonStats()
  {
    return $this->commonStats;
  }
  
  public function setTopUnigramStats($topUnigramStats)
  {
    $this->topUnigramStats = $topUnigramStats;
  }
  
  public function getTopUnigramStats()
  {
    return $this->topUnigramStats;
  }
}


class_alias(XPSStringStats::class, 'Google_Service_CloudNaturalLanguage_XPSStringStats');
