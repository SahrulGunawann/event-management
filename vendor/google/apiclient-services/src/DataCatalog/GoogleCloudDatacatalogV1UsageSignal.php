<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1UsageSignal extends \Google\Model
{
  protected $commonUsageWithinTimeRangeType = GoogleCloudDatacatalogV1CommonUsageStats::class;
  protected $commonUsageWithinTimeRangeDataType = 'map';
  
  public $favoriteCount;
  
  public $updateTime;
  protected $usageWithinTimeRangeType = GoogleCloudDatacatalogV1UsageStats::class;
  protected $usageWithinTimeRangeDataType = 'map';

  
  public function setCommonUsageWithinTimeRange($commonUsageWithinTimeRange)
  {
    $this->commonUsageWithinTimeRange = $commonUsageWithinTimeRange;
  }
  
  public function getCommonUsageWithinTimeRange()
  {
    return $this->commonUsageWithinTimeRange;
  }
  
  public function setFavoriteCount($favoriteCount)
  {
    $this->favoriteCount = $favoriteCount;
  }
  
  public function getFavoriteCount()
  {
    return $this->favoriteCount;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUsageWithinTimeRange($usageWithinTimeRange)
  {
    $this->usageWithinTimeRange = $usageWithinTimeRange;
  }
  
  public function getUsageWithinTimeRange()
  {
    return $this->usageWithinTimeRange;
  }
}


class_alias(GoogleCloudDatacatalogV1UsageSignal::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1UsageSignal');
