<?php


namespace Google\Service\Bigquery;

class SearchStatistics extends \Google\Collection
{
  
  public const INDEX_USAGE_MODE_INDEX_USAGE_MODE_UNSPECIFIED = 'INDEX_USAGE_MODE_UNSPECIFIED';
  
  public const INDEX_USAGE_MODE_UNUSED = 'UNUSED';
  
  public const INDEX_USAGE_MODE_PARTIALLY_USED = 'PARTIALLY_USED';
  
  public const INDEX_USAGE_MODE_FULLY_USED = 'FULLY_USED';
  protected $collection_key = 'indexUnusedReasons';
  protected $indexPruningStatsType = IndexPruningStats::class;
  protected $indexPruningStatsDataType = 'array';
  protected $indexUnusedReasonsType = IndexUnusedReason::class;
  protected $indexUnusedReasonsDataType = 'array';
  
  public $indexUsageMode;

  
  public function setIndexPruningStats($indexPruningStats)
  {
    $this->indexPruningStats = $indexPruningStats;
  }
  
  public function getIndexPruningStats()
  {
    return $this->indexPruningStats;
  }
  
  public function setIndexUnusedReasons($indexUnusedReasons)
  {
    $this->indexUnusedReasons = $indexUnusedReasons;
  }
  
  public function getIndexUnusedReasons()
  {
    return $this->indexUnusedReasons;
  }
  
  public function setIndexUsageMode($indexUsageMode)
  {
    $this->indexUsageMode = $indexUsageMode;
  }
  
  public function getIndexUsageMode()
  {
    return $this->indexUsageMode;
  }
}


class_alias(SearchStatistics::class, 'Google_Service_Bigquery_SearchStatistics');
