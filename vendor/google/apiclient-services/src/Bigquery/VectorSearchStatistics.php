<?php


namespace Google\Service\Bigquery;

class VectorSearchStatistics extends \Google\Collection
{
  
  public const INDEX_USAGE_MODE_INDEX_USAGE_MODE_UNSPECIFIED = 'INDEX_USAGE_MODE_UNSPECIFIED';
  
  public const INDEX_USAGE_MODE_UNUSED = 'UNUSED';
  
  public const INDEX_USAGE_MODE_PARTIALLY_USED = 'PARTIALLY_USED';
  
  public const INDEX_USAGE_MODE_FULLY_USED = 'FULLY_USED';
  protected $collection_key = 'storedColumnsUsages';
  protected $indexUnusedReasonsType = IndexUnusedReason::class;
  protected $indexUnusedReasonsDataType = 'array';
  
  public $indexUsageMode;
  protected $storedColumnsUsagesType = StoredColumnsUsage::class;
  protected $storedColumnsUsagesDataType = 'array';

  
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
  
  public function setStoredColumnsUsages($storedColumnsUsages)
  {
    $this->storedColumnsUsages = $storedColumnsUsages;
  }
  
  public function getStoredColumnsUsages()
  {
    return $this->storedColumnsUsages;
  }
}


class_alias(VectorSearchStatistics::class, 'Google_Service_Bigquery_VectorSearchStatistics');
