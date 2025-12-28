<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1UsageSignal extends \Google\Model
{
  public $updateTime;
  protected $usageWithinTimeRangeType = GoogleCloudDatacatalogV1beta1UsageStats::class;
  protected $usageWithinTimeRangeDataType = 'map';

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


class_alias(GoogleCloudDatacatalogV1beta1UsageSignal::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1UsageSignal');
