<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSCategoryStats extends \Google\Collection
{
  protected $collection_key = 'topCategoryStats';
  protected $commonStatsType = XPSCommonStats::class;
  protected $commonStatsDataType = '';
  protected $topCategoryStatsType = XPSCategoryStatsSingleCategoryStats::class;
  protected $topCategoryStatsDataType = 'array';

  
  public function setCommonStats(XPSCommonStats $commonStats)
  {
    $this->commonStats = $commonStats;
  }
  
  public function getCommonStats()
  {
    return $this->commonStats;
  }
  
  public function setTopCategoryStats($topCategoryStats)
  {
    $this->topCategoryStats = $topCategoryStats;
  }
  
  public function getTopCategoryStats()
  {
    return $this->topCategoryStats;
  }
}


class_alias(XPSCategoryStats::class, 'Google_Service_CloudNaturalLanguage_XPSCategoryStats');
